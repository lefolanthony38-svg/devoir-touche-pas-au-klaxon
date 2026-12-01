
CREATE DATABASE IF NOT EXISTS tpak CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tpak;
CREATE TABLE IF NOT EXISTS employe (
    id_employe INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    admin BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE IF NOT EXISTS agence (
    id_agence INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS trajet (
    id_trajet INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    nb_places_total INT NOT NULL,
    nb_places_dispo INT NOT NULL,
    id_agence_arrivee INT NOT NULL,
    id_agence_depart INT NOT NULL,
    id_employe INT NOT NULL,
    FOREIGN KEY (id_agence_arrivee) REFERENCES agence(id_agence) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_agence_depart) REFERENCES agence(id_agence) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_employe) REFERENCES employe(id_employe)
);

