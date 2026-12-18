<?php

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/b.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function() {
    $pdo = Database::connexion();

    // 1. Lecture du formulaire
    $req      = Flight::request()->data;
    $client   = trim((string) ($req->client ?? ''));
    $couverts = trim((string) ($req->couverts ?? ''));
    $menu     = (string) ($req->menu ?? '');
    $debut    = (string) ($req->date_debut ?? '');
    $fin      = (string) ($req->date_fin ?? '');
    $dateJour = (string) ($req->date_jour ?? '2026-03-02');

    $erreur = null;

    // T2 : R1
    $n = filter_var($couverts, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);

    if ($client === '' || mb_strlen($client) > 40) {     
        $erreur = "R1 : le nom doit faire entre 1 et 40 caractères.";
    } elseif ($n === false) {
        $erreur = "R1 : les couverts doivent être un entier entre 1 et 50.";
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $st->execute([$menu]);
        if ((int) $st->fetchColumn() === 0) {
            $erreur = "R1 : ce menu n'existe pas.";
        }
    }

    // T2 : R2
    if ($erreur === null) {
        // Je caste les dates IA 
        // dans une fonction que B a cree 
        $d1 = parseDateIso($debut);
        $d2 = parseDateIso($fin);

        if (!$d1 || $d1->format('Y-m-d') !== $debut || !$d2 || $d2->format('Y-m-d') !== $fin) {
            $erreur = "R2 : dates invalides (format AAAA-MM-JJ).";
        } elseif ($d2 < $d1) {
            $erreur = "R2 : la date de fin est avant la date de début.";
        } elseif ($d1->diff($d2)->days + 1 > 5) {
            $erreur = "R2 : la durée maximale est de 5 jours.";
        }
    }

    // R3
    if ($erreur === null) {
        $erreur = verifierDelaiPreparation($dateJour, $debut);
    }
    // R4
    if ($erreur === null) {
        $erreur = verifierDisponibilite($pdo,$debut, $fin, (int)$couverts);
    }
    // T1 : enregistrement
    if ($erreur === null) {
        $pdo->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
        )->execute([$client, $menu, $n, $debut, $fin, $dateJour]);   // <-- $client
    }

    // 4. Réaffichage
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $erreur ?? 'Réservation enregistrée.',
        'type'         => $erreur === null ? 'succes' : 'erreur',
        'saisie'       => $erreur === null ? [] : $req->getData(),
        'dateJour'     => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// Pour afficher les erreurs :
Flight::set('flight', true);
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true); // Envoie aussi les erreurs dans les logs du serveur


Flight::start();
