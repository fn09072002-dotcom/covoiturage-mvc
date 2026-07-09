<?php

// $_SESSION['voitures'] = tableau numerique d'associatifs [id, conducteur_id, immatriculation, modele, nbre_places]

function initVoitures() {
    if (!isset($_SESSION['voitures'])) {
        $_SESSION['voitures'] = [];
    }
}

function listerVoituresParConducteur($conducteurId) {
    initVoitures();
    return array_values(array_filter($_SESSION['voitures'], function ($v) use ($conducteurId) {
        return (int) $v['conducteur_id'] === (int) $conducteurId;
    }));
}

function trouverVoitureParId($id) {
    initVoitures();
    foreach ($_SESSION['voitures'] as $v) {
        if ((int) $v['id'] === (int) $id) {
            return $v;
        }
    }
    return null;
}

function creerVoiture($conducteurId, $immatriculation, $modele, $nbrePlaces) {
    initVoitures();
    $id = count($_SESSION['voitures']) + 1;

    $_SESSION['voitures'][] = [
        'id'              => $id,
        'conducteur_id'   => $conducteurId,
        'immatriculation' => $immatriculation,
        'modele'          => $modele,
        'nbre_places'     => $nbrePlaces,
    ];

    return $id;
}
