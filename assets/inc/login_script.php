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
                $query = $db->prepare("SELECT id_Compte FROM compte WHERE id_Compte = :id AND Mdp_Hash= :mdp");
                $query->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
                $query->bindValue(':mdp', $_POST['mdp'], PDO::PARAM_STR);

                //éxécution de la requête
                $query->execute();
                $members_array = $query->fetchAll();

                $row_count = count($members_array);

                //Vérification qu'au moins un compte correspondant à été trouvé
                if($row_count>0) 
                {
                    $member_row = $members_array[0];
                    $_SESSION['compte'] = $member_row;
                }
                else {
                    echo "Identifants incorrects";
                }
            }
        }
    }
?>