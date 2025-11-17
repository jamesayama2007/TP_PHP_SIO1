<?php
// Fichier : model/etudiantModel.php

// On inclut le fichier de connexion à la BDD
require_once 'database.php';

/**
 * Enregistre un nouvel étudiant dans la base de données
 *
 * @param string $nom Le nom de l'étudiant
 * @param string $prenom Le prénom de l'étudiant
 * @param string $email L'email de l'étudiant
 * @param string $mdp Le mot de passe (en clair pour l'instant)
 *
 * @return bool Vrai si l'inscription a réussi, faux sinon
 */
function inscrireEtudiant(string $nom, string $prenom, string $email, string $mdp): bool
{
    // 1. Récupérer la connexion à la BDD
    $bdd = getBdd();

    // 2. Préparer la requête d'insertion
    // C'est une REQUÊTE PRÉPARÉE pour éviter les injections SQL
    $requete = $bdd->prepare('
        INSERT INTO etudiant (nom, prenom, email, mot_de_passe)
        VALUES (?, ?, ?, ?)
    ');

    // 3. Exécuter la requête en passant les valeurs
    // Les '?' sont remplacés par les valeurs du tableau dans l'ordre
    $succes = $requete->execute([$nom, $prenom, $email, $mdp]);

    return $succes;
}