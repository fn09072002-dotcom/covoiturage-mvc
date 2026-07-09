<?php

require_once __DIR__ . '/../config/database.php';

function creerTrajet($conducteurId, $voitureId, $depart, $destination, $date, $placesDisponibles, $prixPlace) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "INSERT INTO trajets (conducteur_id, voiture_id, depart, destination, date, status, places_disponibles, prix_place)
         VALUES (:conducteur_id, :voiture_id, :depart, :destination, :date, 'en_attente', :places, :prix)"
    );
    $stmt->execute([
        'conducteur_id' => $conducteurId,
        'voiture_id'    => $voitureId,
        'depart'        => $depart,
        'destination'   => $destination,
        'date'          => $date,
        'places'        => $placesDisponibles,
        'prix'          => $prixPlace,
    ]);
    return (int) $pdo->lastInsertId();
}

function trouverTrajetParId($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM trajets WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Rechercher un trajet (RT) puis filtrer sur les places disponibles - logique portee par le Modele
function rechercherEtFiltrer($depart, $destination, $date) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "SELECT * FROM trajets
         WHERE depart LIKE :depart AND destination LIKE :destination AND DATE(date) = :date
         ORDER BY date ASC"
    );
    $stmt->execute([
        'depart'      => '%' . $depart . '%',
        'destination' => '%' . $destination . '%',
        'date'        => $date,
    ]);
    $trajets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return filtrerPlacesDisponibles($trajets);
}

// self-message : ne garde que les trajets ayant au moins une place disponible
function filtrerPlacesDisponibles($trajets) {
    return array_values(array_filter($trajets, function ($t) {
        return (int) $t['places_disponibles'] > 0;
    }));
}

// Reserver un trajet (reservT) - verification avant reservation
function verifierPlacesDisponibles($trajetId, $nbPlaces) {
    $trajet = trouverTrajetParId($trajetId);
    return comparerAvecPlacesDisponibles($trajet, $nbPlaces);
}

// self-message : comparaison interne
function comparerAvecPlacesDisponibles($trajet, $nbPlaces) {
    return $trajet && (int) $trajet['places_disponibles'] >= $nbPlaces;
}

function decrementerPlaces($trajetId, $nbPlaces) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "UPDATE trajets SET places_disponibles = places_disponibles - :nb WHERE id = :id"
    );
    return $stmt->execute(['nb' => $nbPlaces, 'id' => $trajetId]);
}

// Demarrer / Terminer le trajet (DT / TT)
function changerStatutTrajet($id, $status) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE trajets SET status = :status WHERE id = :id");
    return $stmt->execute(['status' => $status, 'id' => $id]);
}

// Mes trajets / Suivi des trajets (LT / ST) - trajets du conducteur connecte
function listerTrajetsParConducteur($conducteurId) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "SELECT t.*,
                (SELECT COALESCE(SUM(r.reserve_places), 0) FROM reservations r
                 WHERE r.trajet_id = t.id AND r.status = 'confirmee') AS places_reservees
         FROM trajets t
         WHERE t.conducteur_id = :conducteur_id
         ORDER BY t.date ASC"
    );
    $stmt->execute(['conducteur_id' => $conducteurId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
