<?php

require_once __DIR__ . '/../config/database.php';

function trouverConducteurParMail($mail) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM conducteurs WHERE mail = :mail");
    $stmt->execute(['mail' => $mail]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function trouverConducteurParId($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM conducteurs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function creerConducteur($nom, $prenom, $mail, $motDePasse) {
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        "INSERT INTO conducteurs (nom, prenom, mail, mot_de_passe) VALUES (:nom, :prenom, :mail, :mdp)"
    );
    $stmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'mail' => $mail,
        'mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
    ]);
    return (int) $pdo->lastInsertId();
}

function verifierMotDePasse($mail, $motDePasse) {
    $conducteur = trouverConducteurParMail($mail);
    if (!$conducteur) {
        return false;
    }
    return password_verify($motDePasse, $conducteur['mot_de_passe']) ? $conducteur : false;
}
