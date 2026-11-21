<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['action']) && $_POST['action'] == "signup") {
        //vérification de l'égalité des mdp
        if($_POST['mdp'] === $_POST['cmdp']) {
            //établissement d'une connexion à la bdd
            $db = db_connect("DBLogin");

            //préparation de la requête d'insertion dans la bdd
            $requete = $db->prepare("INSERT INTO compte(Nom,Prénom,Sexe,Date_Naissance,Mdp_Hash) VALUES(:nom,:prenom,:sexe,:nat,:mdp)");
            $requete->bindValue(':nom', $_POST['nom'], PDO::PARAM_STR);
            $requete->bindValue(':prenom', $_POST['prenom'], PDO::PARAM_STR);
            $requete->bindValue(':sexe', $_POST['genre'], PDO::PARAM_STR);
            $requete->bindValue(':nat', $_POST['mdp'], PDO::PARAM_STR);
            $requete->bindValue(':mdp', $_POST['mdp'], PDO::PARAM_STR);

            //éxécution de la requête
            $requete->execute();
        }
        else {
            echo "les deux mots de passe doivent être identiques";
        }
    }
?>