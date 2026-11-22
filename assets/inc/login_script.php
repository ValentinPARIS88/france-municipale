<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['action']) && $_POST['action'] == "login") {
        $db = db_connect("DBLogin");
        if ($db === false) {
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            exit;
        }
        else {
            //hachage du mdp
            $hash = cipher($_POST['mdp']);

            //préparation d'une requête pour vérifier des identifiants
            $requete = $db->prepare("SELECT id_Compte FROM compte WHERE id_Compte = :id AND Mdp_Hash= :mdp");
            $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
            $requete->bindValue(':mdp', $hash, PDO::PARAM_STR);

            //éxécution de la requête
            $requete->execute();
            $comptes = $requete->fetchAll();

            $nombre = count($comptes);

            //Vérification qu'au moins un compte correspondant à été trouvé
            if($nombre>0) 
            {
                $compte = $comptes[0];
                $_SESSION['compte'] = $compte;
                $db=null;
                get_perms();

            }
            else {
                echo
                '<script>
                    setErr("Identifiants incorrects");
                    showDiv("login");
                </script>';
            }
        }
    }
?>