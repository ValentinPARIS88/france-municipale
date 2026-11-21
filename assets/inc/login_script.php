<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['id'])) {
        if (isset($_POST['mdp'])) {
            $db = db_connect("DBLogin");

            if(!$db->query("SELECT COUNT(*) FROM compte")) {
                echo "<h1>Erreur 500</h1>"; 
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
                    get_perms();

                }
                else {
                    echo "Identifants incorrects";
                }
            }
        }
    }

    function get_perms():void {
        //établissement de la connexion à la bdd
        $db = db_connect("DBLoginPermission");
        if(!$db->query("SELECT COUNT(*) FROM compte_electeur")) {
            echo "<h1>Erreur 500</h1>"; 
        }

        //initialisation des roles
        $_SESSION['roles'] = [];

        //vérifications
        $id = $_SESSION['compte']['id_Compte'];

        $stmt = $db->query("SELECT COUNT(*) FROM compte_electeur WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "ELECTEUR";
        }

        $stmt = $db->query("SELECT COUNT(*) FROM compte_maintenance WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "MAINTENANCE";
        }

        $stmt = $db->query("SELECT COUNT(*) FROM compte_mairie WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "MAIRIE";
        }

        $stmt = $db->query("SELECT COUNT(*) FROM compte_ministere WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "MINISTERE";
        }

        $stmt = $db->query("SELECT COUNT(*) FROM compte_tribunal WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "TRIBUNAL";
        }

        $stmt = $db->query("SELECT COUNT(*) FROM candidat WHERE id_Compte = '".$id."';");
        $perm = $stmt->fetch();
        if($perm !== false) {
            $_SESSION['roles'][] = "CANDIDAT";
        }

        return;
    }
?>