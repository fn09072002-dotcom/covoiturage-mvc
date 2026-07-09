# covoiturage-mvc

Plateforme de covoiturage - projet UML/MVC, ODC Sonatel Academy, Promotion 8.

## Architecture

Stockage actuel : **$_SESSION** (comme `rdv-medical-mvc` et `fastfood-mvc`), pas de base de
donnees pour l'instant. `config/schema.sql` est garde comme reference pour une migration
future vers MySQL/PDO si besoin (il suffira de reecrire les fonctions des fichiers `model/`,
les signatures ne changent pas).

```
covoiturage-mvc/
├── index.php                Front Controller
├── config/
│   └── schema.sql            Reference pour une future migration vers MySQL
├── controller/
│   ├── auth_controller.php          Connexion / inscription / deconnexion
│   ├── trajet_controller.php        Publier, suivi, demarrer, terminer, rechercher
│   └── reservation_controller.php   Reserver + paiement
├── model/
│   ├── conducteur_model.php
│   ├── voiture_model.php
│   ├── trajet_model.php
│   └── reservation_model.php
├── service/
│   └── service_bancaire.php   Acteur secondaire : paiement + versement conducteur
├── view/
│   ├── conducteur/     login, register, mes_trajets, publier_trajet, suivi_trajets
│   └── passager/       rechercher_trajet, resultat_recherche, reserver_trajet, paiement, confirmation
└── utils/
    ├── router.php
    └── vue.php
```

## Routes

| Route | Methode | Fonction |
|---|---|---|
| auth.login | GET/POST | connexion |
| auth.register | GET/POST | inscription |
| auth.deconnexion | GET | deconnexion |
| trajet.mesTrajets | GET | mesTrajets |
| trajet.publier | GET/POST | publierTrajet |
| trajet.suivi | GET | suiviTrajets |
| trajet.demarrer | POST | demarrerTrajet |
| trajet.terminer | POST | terminerTrajet |
| trajet.rechercher | GET/POST | rechercherTrajet |
| reservation.reserver | GET/POST | reserverTrajet |
| reservation.paiement | GET | afficherPaiement |
| reservation.payer | POST | payerReservation |

## Installation

Aucune base de donnees a configurer : les donnees vivent dans `$_SESSION` le temps de la
session PHP (elles sont perdues a la fermeture du navigateur ou apres `auth.deconnexion`).

```bash
php -S localhost:8000
```
Puis ouvrir `http://localhost:8000/index.php?route=auth.login`.
