<?php
    require __DIR__ . '/db_connect.php';

    //chargement de la session
    session_start();

    if (isset($_POST['id'])) {
        if (isset($_POST['mdp'])) {
            $db = db_connect("DBLogin");
            if ($db === false) {
                http_response_code(500);
                echo "<h1>Erreur 500</h1>";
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

    function get_perms() {
        $db = db_connect("DBLoginPermission");
        if ($db === false) {
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            exit;
        }

        //asociation table/role
        $tables = [
            'compte_electeur'    => 'ELECTEUR',
            'compte_maintenance' => 'MAINTENANCE',
            'compte_mairie'      => 'MAIRIE',
            'compte_ministere'   => 'MINISTERE',
            'compte_tribunal'    => 'TRIBUNAL',
            'candidats'          => 'CANDIDAT',
        ];

        $id = $db->quote($_SESSION['compte']['id_Compte']);
        $roles = [];

        try {
            foreach ($tables as $table => $role) {
                $res = $db->query("SELECT 1 FROM `{$table}` WHERE id_Compte = {$id} LIMIT 1");
                if ($res !== false && $res->fetchColumn() !== false) {
                    $roles[] = $role;
                }
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            exit;
        }

        $_SESSION['roles'] = $roles;
    }
?>