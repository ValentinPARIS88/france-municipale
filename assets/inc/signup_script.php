<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['action']) && $_POST['action'] == "signup") {
        //vérification de l'égalité des mdp
        if($_POST['mdp'] === $_POST['cmdp']) {
            //inscription du compte dans la bd
        }
        else {
            echo "les deux mots de passe doivent être identiques";
        }
    }
?>