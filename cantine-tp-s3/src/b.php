<?php
declare(strict_types=1);

function parseDateIso(string $date): ?DateTimeImmutable
{
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if ($dt === false || $dt->format('Y-m-d') !== $date) {
        return null;
    }
    return $dt;
}

/**
 * R3 : Délai de préparation (Le premier jour doit tomber au moins 2 jours après la date du jour.)
 * Retourne null si OK, sinon un message avec "R3 : ... ".
 */
function verifierDelaiPreparation(string $dateDuJour, string $dateDebut): ?string
{
    $today = parseDateIso($dateDuJour);
    $debut = parseDateIso($dateDebut);

    if ($today === null || $debut === null) {
        return 'R3 : format de date invalide.';
    }

    $minDebut = $today->modify('+2 days');
    if ($debut < $minDebut) {
        return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
    }

    return null;
}

/**
 * Calcule le total des couverts confirmés pour un jour donné (YYYY-MM-DD).
 */
function couvertsConfirmesLeJour(PDO $pdo, string $jour): int
{
    $sql = "
        SELECT COALESCE(SUM(couverts), 0)
        FROM reservations
        WHERE statut = 'confirmee'
          AND date_debut <= :jour
          AND date_fin >= :jour
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':jour' => $jour]);

    return (int) $stmt->fetchColumn();
}

/**
 * R4 : Disponibilite (couverts déjà réservés ce jour-là + couverts demandés ≤ 120)
 * Retourne null si OK, sinon un message "R4 : ... ".
 */
function verifierDisponibilite(
    PDO $pdo,
    string $dateDebut,
    string $dateFin,
    int $couvertsDemandes,
    int $capaciteMax = 120
): ?string {
    $debut = parseDateIso($dateDebut);
    $fin = parseDateIso($dateFin);

    if ($debut === null || $fin === null || $fin < $debut) {
        return 'Periode invalide.';
    }

    for ($courant = $debut; $courant <= $fin; $courant = $courant->modify('+1 day')) {
        $jour = $courant->format('Y-m-d');
        $dejaPris = couvertsConfirmesLeJour($pdo, $jour);

        if ($dejaPris + $couvertsDemandes > $capaciteMax) {
            return "Capacite dépassee le {$jour} ({$dejaPris} deja reserves).";
        }
    }

    return null;
}

?>