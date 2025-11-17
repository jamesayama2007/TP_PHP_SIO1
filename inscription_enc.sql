CREATE DATABASE IF NOT EXISTS enc_parcoursup
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Se positionner sur la base de données
USE enc_parcoursup;

-- Créer la table pour les étudiants
CREATE TABLE IF NOT EXISTS etudiant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);
