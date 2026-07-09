CREATE DATABASE IF NOT EXISTS covoiturage CHARACTER SET utf8mb4;
USE covoiturage;

CREATE TABLE conducteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    mail VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conducteur_id INT NOT NULL,
    immatriculation VARCHAR(20) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    nbre_places INT NOT NULL,
    FOREIGN KEY (conducteur_id) REFERENCES conducteurs(id)
);

CREATE TABLE trajets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conducteur_id INT NOT NULL,
    voiture_id INT NOT NULL,
    depart VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    date DATETIME NOT NULL,
    status ENUM('en_attente', 'en_cours', 'termine') NOT NULL DEFAULT 'en_attente',
    places_disponibles INT NOT NULL,
    prix_place DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (conducteur_id) REFERENCES conducteurs(id),
    FOREIGN KEY (voiture_id) REFERENCES voitures(id)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trajet_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    adresse VARCHAR(150) NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('en_attente', 'confirmee', 'annulee') NOT NULL DEFAULT 'en_attente',
    reserve_places INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (trajet_id) REFERENCES trajets(id)
);
