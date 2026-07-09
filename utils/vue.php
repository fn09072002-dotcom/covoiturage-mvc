<?php

// Vue.afficher(donnees) : charge un fichier de vue et retourne le HTML genere sous forme de chaine.
function afficher($cheminVue, $donnees = []) {
    extract($donnees);
    ob_start();
    require __DIR__ . '/../view/' . $cheminVue . '.php';
    return ob_get_clean();
}
