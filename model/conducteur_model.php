<?php

// Stockage en memoire via $_SESSION, comme dans rdv-medical-mvc et fastfood-mvc.
// $_SESSION['conducteurs'] = tableau numerique d'associatifs [id, nom, prenom, mail, mot_de_passe]

function initConducteurs() {
    if (!isset($_SESSION['conducteurs'])) {
        $_SESSION['conducteurs'] = [];
    }
}

function trouverConducteurParMail($mail) {
    initConducteurs();
    foreach ($_SESSION['conducteurs'] as $c) {
        if ($c['mail'] === $mail) {
            return $c;
        }
    }
    return null;
}

function trouverConducteurParId($id) {
    initConducteurs();
    foreach ($_SESSION['conducteurs'] as $c) {
        if ((int) $c['id'] === (int) $id) {
            return $c;
        }
    }
    return null;
}

function creerConducteur($nom, $prenom, $mail, $motDePasse) {
    initConducteurs();
    $id = count($_SESSION['conducteurs']) + 1;

    $_SESSION['conducteurs'][] = [
        'id'           => $id,
        'nom'          => $nom,
        'prenom'       => $prenom,
        'mail'         => $mail,
        'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
    ];

    return $id;
}

function verifierMotDePasse($mail, $motDePasse) {
    $conducteur = trouverConducteurParMail($mail);
    if (!$conducteur) {
        return false;
    }
    return password_verify($motDePasse, $conducteur['mot_de_passe']) ? $conducteur : false;
}
