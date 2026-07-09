# covoiturage-mvc

Plateforme de covoiturage - projet UML/MVC, ODC Sonatel Academy, Promotion 8.

## Architecture

```
covoiturage-mvc/
├── index.php                Front Controller
├── config/
│   ├── database.php         Connexion PDO
│   └── schema.sql            Tables (conducteurs, voitures, trajets, reservations)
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

1. Importer `config/schema.sql` dans MySQL.
2. Ajuster les identifiants dans `config/database.php`.
3. `php -S localhost:8000`
