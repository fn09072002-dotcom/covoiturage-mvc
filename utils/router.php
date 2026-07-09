<?php

function router($route) {
    $routes = [
        'auth.login'              => 'connexion',
        'auth.register'           => 'inscription',
        'auth.deconnexion'        => 'deconnexion',

        'trajet.mesTrajets'       => 'mesTrajets',
        'trajet.publier'          => 'publierTrajet',
        'trajet.suivi'            => 'suiviTrajets',
        'trajet.demarrer'         => 'demarrerTrajet',
        'trajet.terminer'         => 'terminerTrajet',
        'trajet.rechercher'       => 'rechercherTrajet',

        'reservation.reserver'    => 'reserverTrajet',
        'reservation.paiement'    => 'afficherPaiement',
        'reservation.payer'       => 'payerReservation',
    ];

    if (!array_key_exists($route, $routes)) {
        http_response_code(404);
        return "Page non trouvee : route '$route' inconnue.";
    }

    $fonction = $routes[$route];
    if (!function_exists($fonction)) {
        http_response_code(500);
        return "Erreur serveur : le controleur '$fonction' n'existe pas.";
    }

    return $fonction();
}
