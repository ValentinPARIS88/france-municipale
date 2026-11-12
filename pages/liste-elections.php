<!Doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des élections — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/liste-elec.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
    </head>
    <body>
        <?php
            require __DIR__ . '/../parts/part_header.php';
            require __DIR__ . '/../assets/inc/db_connect.php';
            $bdd = db_connect();
        ?>
        <h1>Liste des élections programmées</h1>
        <div class="liste">
            <?php
                //test de la connexion
                if(!$bdd->query("SELECT * FROM election;")) {
                    echo "Erreur 500";
                }

                //récupération des données pour chaque élection
                foreach($bdd->query("SELECT * FROM election;") as $election) {
                    //récupération du nom de la commune/métropole/secteur/arrondissement


                    //cas d'une commune
                    $stmt = $bdd->query("SELECT Code_INSEE_Commune FROM election_commune WHERE id_election = ".$election['id_election'].";");
                    $lieu = $stmt->fetch();
                    if($lieu !== false) {
                        $stmt = $bdd->query("SELECT Nom FROM commune WHERE Code_INSEE_Commune = '".$lieu['Code_INSEE_Commune']."';");
                        $nom = $stmt->fetch();
                        $nom = $lieu['Code_INSEE_Commune'] . " - " . $nom['Nom'];
                    } else {
                        //cas d'une métropole
                        $stmt = $bdd->query("SELECT id_Metropole FROM election_metropole WHERE id_election = ".$election['id_election'].";");
                        $lieu = $stmt->fetch();
                        if($lieu !== false) {
                            $stmt = $bdd->query("SELECT Nom_Metropole FROM metropole WHERE id_Metropole = '".$lieu['id_Metropole']."';");
                            $nom = $stmt->fetch();
                            $nom = $nom['Nom_Metropole'];
                        } else {
                            //cas d'un arrondissement
                            $stmt = $bdd->query("SELECT Code_INSEE_Arrondissement FROM election_arrondissement WHERE id_election = ".$election['id_election'].";");
                            $lieu = $stmt->fetch();
                            if($lieu !== false) {
                                $stmt = $bdd->query("SELECT Code_INSEE_Commune FROM arrondissement WHERE Code_INSEE_Arrondissement = '".$lieu['Code_INSEE_Arrondissement']."';");
                                $comm = $stmt->fetch();
                                if($comm !== false) {
                                    $stmt = $bdd->query("SELECT Nom FROM commune WHERE Code_INSEE_Commune = '".$comm['Code_INSEE_Commune']."';");
                                    $nom = $stmt->fetch();
                                    $code = substr($lieu['Code_INSEE_Arrondissement'],3);
                                    if($code == "CT") {
                                        $nom = $lieu['Code_INSEE_Arrondissement'] . " - " . $nom['Nom'] . " (Centre)";
                                    } else {
                                        $nom = $lieu['Code_INSEE_Arrondissement'] . " - " . $nom['Nom'] . " (" . $code . "e)";
                                    }
                                } else {
                                    echo "Erreur 502 : donnée manquante";
                                }
                            } else {
                                //cas d'un secteur
                                $stmt = $bdd->query("SELECT Code_INSEE_Secteur FROM election_secteur WHERE id_election = ".$election['id_election'].";");
                                $lieu = $stmt->fetch();
                                if($lieu !== false) {
                                    $stmt = $bdd->query("SELECT Code_INSEE_Commune, Numero FROM secteur WHERE Code_INSEE_Secteur = '".$lieu['Code_INSEE_Secteur']."';");
                                    $comm = $stmt->fetch();
                                    if($comm !== false) {
                                        $stmt = $bdd->query("SELECT Nom FROM commune WHERE Code_INSEE_Commune = '".$comm['Code_INSEE_Commune']."';");
                                        $nom = $stmt->fetch();
                                        $nom = $lieu['Code_INSEE_Secteur'] . " - " . $nom['Nom'] . "(Secteur " . $comm['Numero'] . ")";
                                    } else {
                                        echo "Erreur 502 : donnée manquante";
                                    }
                                }
                            }
                        }
                    }

                    //dernière vérification
                    if($nom === null) {
                        echo "Erreur 503 : Aucune données";
                    }

                    //récupération et mise en forme des dates
                    $dates_tour_1 = str_replace("-","/",$election['Date_Debut_Election_Tour_1']) . " - " . str_replace("-","/",$election['Date_Fin_Election_Tour_1']);

                    if($election['Second_Tour'] == true) {
                        $dates_tour_2 = str_replace("-","/",$election['Date_Debut_Election_Tour_2']) . " - " . str_replace("-","/",$election['Date_Fin_Election_Tour_2']);
                    } else {
                        $dates_tour_2 = "∅";
                    }

                    //affichage
                    echo 
                    "<article class ='election'>
                        <h1>" . $nom . "</h1>
                        <p><b>1er Tour :</b> " . $dates_tour_1 . "</p>
                        <p><b>2nd Tour :</b> " . $dates_tour_2 . "</p>
                        <p><i>" . $election['Raison_Election'] . "</i></p>
                    </article>";
                }
            ?>
        </div>
    </body>
</html>