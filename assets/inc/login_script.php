<?php
    require __DIR__ . '/db_connect.php';

    if (isset($_POST['login'])) {
        if (isset($_POST["password"])) {
            $db = db_connect("DBLogin");

            if(!$db->query("SELECT COUNT(*) FROM 'compte'")) {
                echo "<h1>Erreur 500</h1>"; 
            }
            else {
                //préparation de la requête
                //vérification des infos de connexion
                //mise en place de variables de session
            }
        }
    }
?>