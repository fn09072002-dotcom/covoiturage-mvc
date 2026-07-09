<?php

require_once __DIR__ . '/../model/conducteur_model.php';
require_once __DIR__ . '/../model/voiture_model.php';
require_once __DIR__ . '/../utils/vue.php';

function connexion() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return afficher('conducteur/login');
    }

    $mail = trim($_POST['mail'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $conducteur = verifierMotDePasse($mail, $motDePasse);
    if (!$conducteur) {
        return afficher('conducteur/login', ['erreur' => 'Email ou mot de passe incorrect.']);
    }

    $_SESSION['conducteur_id'] = $conducteur['id'];
    header('Location: index.php?route=trajet.mesTrajets');
    exit();
}

function inscription() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return afficher('conducteur/register');
    }

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $mail = trim($_POST['mail'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($motDePasse !== $confirmation) {
        return afficher('conducteur/register', ['erreur' => 'Les mots de passe ne correspondent pas.']);
    }

    $conducteurId = creerConducteur($nom, $prenom, $mail, $motDePasse);
    $_SESSION['conducteur_id'] = $conducteurId;

    // Voiture par defaut pour pouvoir tester tout de suite "Publier un trajet"
    // (a remplacer par un vrai formulaire "Ajouter une voiture" plus tard)
    creerVoiture($conducteurId, 'DK-0000-AA', 'Voiture par defaut', 4);

    header('Location: index.php?route=trajet.mesTrajets');
    exit();
}

function deconnexion() {
    session_destroy();
    header('Location: index.php?route=auth.login');
    exit();
}
