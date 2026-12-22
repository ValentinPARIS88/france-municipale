<?php
    if (isset($_POST['action']) && $_POST['action'] == "signup") {
        //vérification de l'égalité des mdp
        if($_POST['mdp'] === $_POST['cmdp']) {
            //établissement d'une connexion à la bdd
            $db = db_connect("DBLogin");
            if ($db === false) {
                http_response_code(500);
                echo "<h1>Erreur 500</h1>";
                exit;
            }

            //vérification de l'unicité de l'identifiant
            $requete = $db->prepare("SELECT id_Compte FROM compte WHERE id_Compte = :id");
            $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
            $requete->execute();
            $comptes = $requete->fetchAll();

            $nombre = count($comptes);
            if ($nombre>0) {
                echo
                '<script>
                    setErr("Identifiant unique associé à un compte existant");
                    showDiv("signup");
                </script>';
                exit;
            }

            //hachage du mdp
            $hash = cipher($_POST['mdp']);

            //préparation de la requête d'insertion dans la bdd
            $requete = $db->prepare("INSERT INTO compte(id_Compte,Nom,Prenom,Sexe,Date_Naissance,Mdp_Hash) VALUES(:id,:nom,:prenom,:sexe,:nat,:mdp)");
            $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
            $requete->bindValue(':nom', $_POST['nom'], PDO::PARAM_STR);
            $requete->bindValue(':prenom', $_POST['prenom'], PDO::PARAM_STR);
            $requete->bindValue(':sexe', strtoupper($_POST['genre']), PDO::PARAM_STR);
            $requete->bindValue(':nat', $_POST['date'], PDO::PARAM_STR);
            $requete->bindValue(':mdp', $hash, PDO::PARAM_STR);

            //éxécution de la requête
            try {
                $requete->execute();
            } catch (PDOException $e) {
                http_response_code(500);
                echo "<h1>Erreur 500</h1>";
                exit;
            }

            //récuperation du nouveau compte
            $requete = $db->prepare("SELECT id_Compte, Prenom FROM compte WHERE id_Compte = :id");
            $requete->bindValue(':id', $_POST['id'], PDO::PARAM_STR);
            $requete->execute();
            $compte = $requete->fetch(PDO::FETCH_ASSOC);

            if ($compte)
            {
                // Sécurisation de la session après inscription
                session_regenerate_id(true);

                // Enregistrement du compte dans la session
                $_SESSION['compte'] = [
                    'id_Compte' => $compte['id_Compte'],
                    'Prenom' => $compte['Prenom']
                ];

                $db = null;
                get_perms();

                header("Location: /france-municipale/");
                exit;
            }
            else {
                http_response_code(500);
                echo "<h1>Erreur 500</h1>";
                exit;
            }
        }
        else {
            $signup_error = "Les deux mots de passe doivent être égaux";
        }
    }
?>