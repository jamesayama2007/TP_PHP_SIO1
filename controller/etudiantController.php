<?php
// Fichier : controller/etudiantController.php

// On inclut le modèle
require_once __DIR__ . '/../model/etudiantModel.php';

/**
 * Action : Affiche le formulaire d'inscription
 */
function afficherFormulaire():void
{
    // Le contrôleur demande à la vue d'afficher le formulaire
    require_once __DIR__ . '/../view/formulaireInscription.php';
}

/**
 * Action : Traite les données du formulaire d'inscription
 */
function traiterInscription():void
{
    // 1. Vérifier si les données POST existent
    if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['email']) && isset($_POST['mot_de_passe'])) {
        
        // 2. Récupérer les données
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $mdp = $_POST['mot_de_passe'];

        // 3. Tenter d'inscrire l'étudiant (Appel au Modèle)
        try {
            // Le contrôleur demande au modèle d'inscrire l'étudiant
            $succes = inscrireEtudiant($nom, $prenom, $email, $mdp);

            // 4. Afficher la vue correspondante
            if ($succes) {
                // Si le modèle dit que c'est OK, on affiche la vue "succès"
                require_once __DIR__ . '/../view/succesInscription.php';
            } else {
                // Si le modèle dit que ça n'a pas marché (cas rare ici)
                require_once __DIR__ . '/../view/erreurInscription.php';
            }

        } catch (Exception $e) {
            // Si le modèle lève une exception (ex: email déjà utilisé),
            // on affiche la vue "erreur"
            require_once __DIR__ . '/../view/erreurInscription.php';
        }

    } else {
        // Si les données POST sont manquantes
        echo "Erreur : tous les champs du formulaire sont requis.";
    }
}