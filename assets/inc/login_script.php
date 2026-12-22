<?php
    require_once __DIR__ . '/db_connect.php';
    require_once __DIR__ . '/hash.php';

    if (isset($_POST['action']) && $_POST['action'] == "login") {
        $db = db_connect("DBLogin");

        if ($db === false) {
            echo "<h1>Erreur 500</h1>";
            exit;
        }
        else {
            //récupération du compte correspondant à l'identifiant
            $requete = $db->prepare("SELECT id_Compte, Prenom, Mdp_Hash FROM compte WHERE id_Compte = :id");
            $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);

            //éxécution de la requête
            $requete->execute();
            $compte = $requete->fetch(PDO::FETCH_ASSOC);

            //Vérification du mot de passe
            if ($compte && hash_equals($compte['Mdp_Hash'], cipher($_POST['mdp']))) 
            {
                session_regenerate_id(true);
                
                $_SESSION['compte'] = [
                    'id_Compte' => $compte['id_Compte'],
                    'Prenom' => $compte['Prenom']
                ];

                $db = null;
                get_perms();

                header("Location: /france-municipale/mon_espace");
                exit;
            }
            else {
                $login_error = "Identifiants incorrects";
            }
        }
    }
?>