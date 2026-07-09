<?php

require_once __DIR__ . '/../model/trajet_model.php';
require_once __DIR__ . '/../model/reservation_model.php';
require_once __DIR__ . '/../service/service_bancaire.php';
require_once __DIR__ . '/../utils/vue.php';

// Reserver un trajet (reservT) - <<extend>> de Liste les trajets
function reserverTrajet() {
    $trajetId = (int) ($_GET['trajet_id'] ?? $_POST['trajet_id'] ?? 0);
    $trajet = trouverTrajetParId($trajetId);

    if (!$trajet) {
        return "Trajet introuvable.";
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return afficher('passager/reserver_trajet', ['trajet' => $trajet]);
    }

    $nbPlaces = (int) ($_POST['nb_places'] ?? 1);
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    // self-message dans le Modele : verifierPlacesDisponibles() -> comparerAvecPlacesDisponibles()
    if (!verifierPlacesDisponibles($trajetId, $nbPlaces)) {
        return afficher('passager/reserver_trajet', [
            'trajet' => $trajet,
            'erreur' => 'Places insuffisantes pour ce trajet.',
        ]);
    }

    $_SESSION['reservation_en_cours'] = [
        'trajet_id' => $trajetId,
        'nb_places' => $nbPlaces,
        'nom'       => $nom,
        'prenom'    => $prenom,
        'telephone' => $telephone,
        'montant'   => $nbPlaces * (float) $trajet['prix_place'],
    ];

    header('Location: index.php?route=reservation.paiement');
    exit();
}

// Payer le trajet (payT) - <<include>> de reservT
function afficherPaiement() {
    $reservation = $_SESSION['reservation_en_cours'] ?? null;
    if (!$reservation) {
        header('Location: index.php?route=trajet.rechercher');
        exit();
    }

    return afficher('passager/paiement', ['reservation' => $reservation]);
}

function payerReservation() {
    $reservation = $_SESSION['reservation_en_cours'] ?? null;
    if (!$reservation) {
        header('Location: index.php?route=trajet.rechercher');
        exit();
    }

    $numeroCarte = $_POST['numero_carte'] ?? '';
    $dateExpiration = $_POST['date_expiration'] ?? '';
    $cvv = $_POST['cvv'] ?? '';

    // <<notify>> Systeme Bancaire
    $resultat = traiterPaiementCarte($reservation['montant'], $numeroCarte, $dateExpiration, $cvv);

    if (!$resultat['succes']) {
        return afficher('passager/paiement', [
            'reservation' => $reservation,
            'erreur' => 'Le paiement a echoue, veuillez reessayer.',
        ]);
    }

    $reservationId = creerReservation(
        $reservation['trajet_id'],
        $reservation['nom'],
        $reservation['prenom'],
        $reservation['telephone'],
        null,
        $reservation['nb_places'],
        $reservation['montant']
    );
    changerStatutReservation($reservationId, 'confirmee');
    decrementerPlaces($reservation['trajet_id'], $reservation['nb_places']);

    unset($_SESSION['reservation_en_cours']);

    return afficher('passager/confirmation', [
        'reservationId' => $reservationId,
        'reference'     => $resultat['reference'],
    ]);
}
