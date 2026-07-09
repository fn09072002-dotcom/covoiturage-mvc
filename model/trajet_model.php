<?php

// $_SESSION['trajets'] = tableau numerique d'associatifs
// [id, conducteur_id, voiture_id, depart, destination, date, status, places_disponibles, prix_place]

function initTrajets() {
    if (!isset($_SESSION['trajets'])) {
        $_SESSION['trajets'] = [];
    }
}

function creerTrajet($conducteurId, $voitureId, $depart, $destination, $date, $placesDisponibles, $prixPlace) {
    initTrajets();
    $id = count($_SESSION['trajets']) + 1;

    $_SESSION['trajets'][] = [
        'id'                 => $id,
        'conducteur_id'      => $conducteurId,
        'voiture_id'         => $voitureId,
        'depart'             => $depart,
        'destination'        => $destination,
        'date'               => $date,
        'status'             => 'en_attente',
        'places_disponibles' => (int) $placesDisponibles,
        'prix_place'         => (float) $prixPlace,
    ];

    return $id;
}

function trouverTrajetParId($id) {
    initTrajets();
    foreach ($_SESSION['trajets'] as $t) {
        if ((int) $t['id'] === (int) $id) {
            return $t;
        }
    }
    return null;
}

// Rechercher un trajet (RT) puis filtrer sur les places disponibles - logique portee par le Modele
function rechercherEtFiltrer($depart, $destination, $date) {
    initTrajets();
    $resultats = array_values(array_filter($_SESSION['trajets'], function ($t) use ($depart, $destination, $date) {
        $matchDepart = ($depart === '') || stripos($t['depart'], $depart) !== false;
        $matchDestination = ($destination === '') || stripos($t['destination'], $destination) !== false;
        $matchDate = ($date === '') || substr($t['date'], 0, 10) === $date;
        return $matchDepart && $matchDestination && $matchDate;
    }));

    return filtrerPlacesDisponibles($resultats);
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
    initTrajets();
    foreach ($_SESSION['trajets'] as &$t) {
        if ((int) $t['id'] === (int) $trajetId) {
            $t['places_disponibles'] -= (int) $nbPlaces;
            return true;
        }
    }
    unset($t);
    return false;
}

// Demarrer / Terminer le trajet (DT / TT)
function changerStatutTrajet($id, $status) {
    initTrajets();
    foreach ($_SESSION['trajets'] as &$t) {
        if ((int) $t['id'] === (int) $id) {
            $t['status'] = $status;
            return true;
        }
    }
    unset($t);
    return false;
}

// Mes trajets / Suivi des trajets (LT / ST) - trajets du conducteur connecte, avec places reservees calculees
function listerTrajetsParConducteur($conducteurId) {
    initTrajets();
    if (!isset($_SESSION['reservations'])) {
        $_SESSION['reservations'] = [];
    }

    $trajets = array_values(array_filter($_SESSION['trajets'], function ($t) use ($conducteurId) {
        return (int) $t['conducteur_id'] === (int) $conducteurId;
    }));

    foreach ($trajets as &$t) {
        $placesReservees = 0;
        foreach ($_SESSION['reservations'] as $r) {
            if ((int) $r['trajet_id'] === (int) $t['id'] && $r['status'] === 'confirmee') {
                $placesReservees += (int) $r['reserve_places'];
            }
        }
        $t['places_reservees'] = $placesReservees;
    }
    unset($t);

    usort($trajets, function ($a, $b) {
        return strcmp($a['date'], $b['date']);
    });

    return $trajets;
}
