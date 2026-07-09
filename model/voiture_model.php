<?php

require_once __DIR__ . '/../config/database.php';

function listerVoituresParConducteur($conducteurId) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM voitures WHERE conducteur_id = :id");
    $stmt->execute(['id' => $conducteurId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function trouverVoitureParId($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function creerVoiture($conducteurId, $immatriculation, $modele, $nbrePlaces) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "INSERT INTO voitures (conducteur_id, immatriculation, modele, nbre_places)
         VALUES (:conducteur_id, :immatriculation, :modele, :nbre_places)"
    );
    $stmt->execute([
        'conducteur_id' => $conducteurId,
        'immatriculation' => $immatriculation,
        'modele' => $modele,
        'nbre_places' => $nbrePlaces,
    ]);
    return (int) $pdo->lastInsertId();
}
