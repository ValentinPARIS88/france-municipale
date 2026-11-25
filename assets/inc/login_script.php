<?php
    require __DIR__ . '/db_connect.php';

    if (isset($_POST['action']) && $_POST['action'] == "login") {
        $db = db_connect("DBLogin");
        if ($db === false) {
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
                header("Location: /france-municipale/mon_espace");
                exit;
            }
            else {
                //préparation d'une requête pour vérifier des identifiants
                $requete = $db->prepare("SELECT id_Compte FROM compte WHERE id_Compte = :id AND Mdp_Hash= :mdp");
                $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
                $requete->bindValue(':mdp', $_POST['mdp'], PDO::PARAM_STR);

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
                    header("Location: /france-municipale/mon_espace");
                    exit;
                }
                else {
                    echo "Identifants incorrects";
                }
            }
        }
    }
?>