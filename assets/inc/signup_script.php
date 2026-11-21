<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['id']) && isset($_POST['mdp']) && isset($_POST['action']) && $_POST['action'] == "signup") {
        //vérification de l'égalité des mdp
        //inscription du compte dans la bd
    }
?>