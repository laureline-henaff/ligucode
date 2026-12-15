<?php

function jourReservations($date, DateTimeZone $fuseau): DateTimeImmutable
{
    if (is_string($date) && preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date)) {
        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $fuseau);
        if ($jour !== false && $jour->format('Y-m-d') === $date && substr($date, 0, 4) !== '0000') {
            return $jour;
        }
    }

    return new DateTimeImmutable('today', $fuseau);
}

function sallesMRBS(PDO $cnx): array
{
    $zones = [];
    foreach ($cnx->query('SELECT * FROM mrbs_area', PDO::FETCH_ASSOC) as $zone) {
        if (empty($zone['disabled'])) {
            $zones[(int) $zone['id']] = $zone['area_name'];
        }
    }

    // Les anciens schémas MRBS ne possèdent pas de colonne disabled.
    $salles = [];
    foreach ($cnx->query('SELECT * FROM mrbs_room ORDER BY room_name, id', PDO::FETCH_ASSOC) as $salle) {
        if (empty($salle['disabled']) && isset($zones[(int) $salle['area_id']])) {
            $salles[(int) $salle['id']] = [
                'zone' => $zones[(int) $salle['area_id']],
                'nom' => $salle['room_name'],
            ];
        }
    }

    return $salles;
}

function occupationsMRBS(PDO $cnx, DateTimeImmutable $jour, array $salles): array
{
    if (!$salles) {
        return [];
    }

    $parametres = [
        $jour->modify('+1 day')->getTimestamp(),
        $jour->getTimestamp(),
    ];
    $sql = 'SELECT room_id, start_time, end_time FROM mrbs_entry
            WHERE start_time < ? AND end_time > ?';
    if (count($salles) === 1) {
        $sql .= ' AND room_id = ?';
        $parametres[] = array_key_first($salles);
    }
    $sql .= ' ORDER BY start_time, room_id, end_time';

    $requete = $cnx->prepare($sql);
    $requete->execute($parametres);
    $occupations = [];
    while ($entree = $requete->fetch(PDO::FETCH_ASSOC)) {
        $salle = $salles[(int) $entree['room_id']] ?? null;
        if ($salle === null) {
            continue;
        }

        $occupations[] = $salle + [
            'debut' => $jour->setTimestamp((int) $entree['start_time']),
            'fin' => $jour->setTimestamp((int) $entree['end_time']),
        ];
    }

    return $occupations;
}
