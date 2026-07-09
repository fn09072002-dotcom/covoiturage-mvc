<?php

require_once __DIR__ . '/../model/trajet_model.php';
require_once __DIR__ . '/../model/voiture_model.php';
require_once __DIR__ . '/../model/reservation_model.php';
require_once __DIR__ . '/../service/service_bancaire.php';
require_once __DIR__ . '/../utils/vue.php';

// <<include>> Authentification : verifie que le conducteur est connecte
function authentification() {
    if (empty($_SESSION['conducteur_id'])) {
        header('Location: index.php?route=auth.login');
        exit();
    }
    return $_SESSION['conducteur_id'];
}

// Liste les trajets (LT) - "Mes trajets"
function mesTrajets() {
    $conducteurId = authentification();
    $trajets = listerTrajetsParConducteur($conducteurId);

    return afficher('conducteur/mes_trajets', ['trajets' => $trajets]);
}

// Enregistrer un trajet (PT) - <<include>> Authentification
function publierTrajet() {
    $conducteurId = authentification();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $voitures = listerVoituresParConducteur($conducteurId);
        return afficher('conducteur/publier_trajet', ['voitures' => $voitures]);
    }

    $voitureId = (int) ($_POST['voiture_id'] ?? 0);
    $depart = trim($_POST['depart'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $places = (int) ($_POST['places'] ?? 0);
    $prix = (float) ($_POST['prix'] ?? 0);

    creerTrajet($conducteurId, $voitureId, $depart, $destination, $date, $places, $prix);

    header('Location: index.php?route=trajet.mesTrajets');
    exit();
}

// Suivi trajet (ST) - <<include>> Authentification ; specialise en Demarrer/Terminer
function suiviTrajets() {
    $conducteurId = authentification();
    $trajets = listerTrajetsParConducteur($conducteurId);

    return afficher('conducteur/suivi_trajets', ['trajets' => $trajets]);
}

// Demarrer le trajet (DT) - specialisation de Suivi trajet
function demarrerTrajet() {
    authentification();
    $trajetId = (int) ($_POST['trajet_id'] ?? 0);

    changerStatutTrajet($trajetId, 'en_cours');

    header('Location: index.php?route=trajet.suivi');
    exit();
}

// Terminer le trajet (TT) - specialisation de Suivi trajet + versement au conducteur
function terminerTrajet() {
    $conducteurId = authentification();
    $trajetId = (int) ($_POST['trajet_id'] ?? 0);

    changerStatutTrajet($trajetId, 'termine');

    $trajet = trouverTrajetParId($trajetId);
    $reservations = listerReservationsParTrajet($trajetId);

    foreach ($reservations as $reservation) {
        verserArgentAuConducteur($conducteurId, $reservation['prix']);
    }

    header('Location: index.php?route=trajet.suivi');
    exit();
}

// Rechercher un trajet (RT) -> Liste les trajets (LT) - cote passager
function rechercherTrajet() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return afficher('passager/rechercher_trajet');
    }

    $depart = trim($_POST['depart'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $date = trim($_POST['date'] ?? '');

    $trajets = rechercherEtFiltrer($depart, $destination, $date);

    return afficher('passager/resultat_recherche', ['trajets' => $trajets]);
}
