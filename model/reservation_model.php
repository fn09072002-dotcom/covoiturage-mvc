<?php

require_once __DIR__ . '/../config/database.php';

function creerReservation($trajetId, $nom, $prenom, $telephone, $adresse, $reservePlaces, $prix) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "INSERT INTO reservations (trajet_id, nom, prenom, telephone, adresse, status, reserve_places, prix)
         VALUES (:trajet_id, :nom, :prenom, :telephone, :adresse, 'en_attente', :reserve_places, :prix)"
    );
    $stmt->execute([
        'trajet_id'      => $trajetId,
        'nom'            => $nom,
        'prenom'         => $prenom,
        'telephone'      => $telephone,
        'adresse'        => $adresse,
        'reserve_places' => $reservePlaces,
        'prix'           => $prix,
    ]);
    return (int) $pdo->lastInsertId();
}

function trouverReservationParId($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function changerStatutReservation($id, $status) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE reservations SET status = :status WHERE id = :id");
    return $stmt->execute(['status' => $status, 'id' => $id]);
}

function listerReservationsParTrajet($trajetId) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE trajet_id = :trajet_id AND status = 'confirmee'");
    $stmt->execute(['trajet_id' => $trajetId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
