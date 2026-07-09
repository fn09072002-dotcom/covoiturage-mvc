<?php

// $_SESSION['reservations'] = tableau numerique d'associatifs
// [id, trajet_id, nom, prenom, telephone, adresse, date, status, reserve_places, prix]

function initReservations() {
    if (!isset($_SESSION['reservations'])) {
        $_SESSION['reservations'] = [];
    }
}

function creerReservation($trajetId, $nom, $prenom, $telephone, $adresse, $reservePlaces, $prix) {
    initReservations();
    $id = count($_SESSION['reservations']) + 1;

    $_SESSION['reservations'][] = [
        'id'             => $id,
        'trajet_id'      => $trajetId,
        'nom'            => $nom,
        'prenom'         => $prenom,
        'telephone'      => $telephone,
        'adresse'        => $adresse,
        'date'           => date('Y-m-d H:i:s'),
        'status'         => 'en_attente',
        'reserve_places' => (int) $reservePlaces,
        'prix'           => (float) $prix,
    ];

    return $id;
}

function trouverReservationParId($id) {
    initReservations();
    foreach ($_SESSION['reservations'] as $r) {
        if ((int) $r['id'] === (int) $id) {
            return $r;
        }
    }
    return null;
}

function changerStatutReservation($id, $status) {
    initReservations();
    foreach ($_SESSION['reservations'] as &$r) {
        if ((int) $r['id'] === (int) $id) {
            $r['status'] = $status;
            return true;
        }
    }
    unset($r);
    return false;
}

function listerReservationsParTrajet($trajetId) {
    initReservations();
    return array_values(array_filter($_SESSION['reservations'], function ($r) use ($trajetId) {
        return (int) $r['trajet_id'] === (int) $trajetId && $r['status'] === 'confirmee';
    }));
}
