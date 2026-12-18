<?php 
require __DIR__ . '/../src/b.php';

function calcul_ecart(String $date_debut, String $date_fin) :int {

    $debut = parseDateIso($date_debut);
    $fin = parseDateIso($date_fin);

    if ($debut === null || $fin === null) {
        throw new InvalidArgumentException('Format de date invalide.');
    }

    $interval = $debut->diff($fin);
    return $interval->days + 1; // +1 pour inclure le jour de début
}
// fonction calcul repas
function calculerRepas($couverts, $debut, $fin) {
    $ecart = calcul_ecart($debut, $fin);
    return $couverts * $ecart;
}
// Calculer le prix de base d'une réservation
function calculerPrixBase($couverts, $debut, $fin, $prixMenu) {
    $repas = calculerRepas($couverts, $debut, $fin);
    return $repas * $prixMenu;
}



?>