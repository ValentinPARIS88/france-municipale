<?php

require_once __DIR__ . '/db_connect.php';

function calculerStatistiques(
    string $niveau,
    string $identifiant = '',
    array $codesSelectionnes = []
): array {

    $pdoElecteurs = db_connect('DBLoginPermission');
    $pdoComptes = db_connect('DBLogin');

    $codesCommunes = null;

    if ($niveau !== 'france') {
        if ($niveau === 'communes') {
            $codesCommunes = $codesSelectionnes;
        } elseif ($niveau === 'commune') {
            $codesCommunes = [$identifiant];
        } else {
            $pdoTerritoires = db_connect('DBCommune');
            $colonne = $niveau === 'region' ? 'p.Nom_Region' : 'p.id_Departement';

            $rechercheCommunes = $pdoTerritoires->prepare("
                SELECT c.Code_INSEE_Commune
                FROM commune c
                INNER JOIN prefecture p ON p.id_Departement = c.id_Departement
                WHERE $colonne = :identifiant
            ");

            $rechercheCommunes->execute(['identifiant' => $identifiant]);

            $codesCommunes = array_column(
                $rechercheCommunes->fetchAll(PDO::FETCH_ASSOC),
                'Code_INSEE_Commune'
            );
        }
    }

    $genres = [
        ['libelle' => 'Hommes', 'total' => 0, 'votants' => 0],
        ['libelle' => 'Femmes', 'total' => 0, 'votants' => 0],
        ['libelle' => 'Autre / non renseigné', 'total' => 0, 'votants' => 0]
    ];

    $tranchesAge = [
        '18-24 ans' => ['total' => 0, 'votants' => 0],
        '25-34 ans' => ['total' => 0, 'votants' => 0],
        '35-49 ans' => ['total' => 0, 'votants' => 0],
        '50-64 ans' => ['total' => 0, 'votants' => 0],
        '65 ans et plus' => ['total' => 0, 'votants' => 0]
    ];

    if ($codesCommunes !== null && $codesCommunes === []) {

        foreach ($genres as &$genre) {
            $genre['pourcentage'] = 0;
        }

        unset($genre);

        $agesVides = [];

        foreach ($tranchesAge as $libelle => $valeurs) {
            $agesVides[] = ['libelle' => $libelle] + $valeurs + ['pourcentage' => 0];
        }

        return [
            'total' => 0,
            'votants' => 0,
            'pourcentage' => 0,
            'genres' => $genres,
            'ages' => $agesVides,
            'partis' => []
        ];
    }

    $where = '';
    $parametres = [];

    if ($codesCommunes !== null) {
        $placeholders = implode(',', array_fill(0, count($codesCommunes), '?'));
        $where = " WHERE e.Code_INSEE_Commune IN ($placeholders)";
        $parametres = $codesCommunes;
    }

    $requete = $pdoElecteurs->prepare("
        SELECT
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN e.a_vote = 1 THEN 1 ELSE 0 END), 0) AS votants
        FROM compte_electeur e
        $where
    ");

    $requete->execute($parametres);
    $resultat = $requete->fetch(PDO::FETCH_ASSOC);

    $total = (int) $resultat['total'];
    $votants = (int) $resultat['votants'];

    $tailleLot = 5000;
    $dernierId = 0;
    $aujourdHui = new DateTimeImmutable('today');

    do {

        $conditionPagination = $where === ''
            ? ' WHERE e.id_Compte > ?'
            : $where . ' AND e.id_Compte > ?';

        $requeteElecteurs = $pdoElecteurs->prepare("
            SELECT
                e.id_Compte,
                e.a_vote
            FROM compte_electeur e
            $conditionPagination
            ORDER BY e.id_Compte ASC
            LIMIT $tailleLot
        ");

        $requeteElecteurs->execute(
            array_merge($parametres, [$dernierId])
        );

        $electeurs = $requeteElecteurs->fetchAll(PDO::FETCH_ASSOC);

        $nombreElecteurs = count($electeurs);

        if ($nombreElecteurs === 0) {
            break;
        }

        $identifiants = array_values(array_unique(
            array_column($electeurs, 'id_Compte')
        ));

        $placeholdersComptes = implode(
            ',',
            array_fill(0, count($identifiants), '?')
        );

        $requeteComptes = $pdoComptes->prepare("
            SELECT
                id_Compte,
                Sexe,
                Date_Naissance
            FROM compte
            WHERE id_Compte IN ($placeholdersComptes)
        ");

        $requeteComptes->execute($identifiants);

        $informationsComptes = [];

        foreach ($requeteComptes->fetchAll(PDO::FETCH_ASSOC) as $compte) {
            $informationsComptes[(int) $compte['id_Compte']] = $compte;
        }

        foreach ($electeurs as $electeur) {

            $idCompte = (int) $electeur['id_Compte'];
            $dernierId = max($dernierId, $idCompte);

            $aVote = (int) $electeur['a_vote'] === 1;

            $compte = $informationsComptes[$idCompte] ?? [];

            $sexe = strtoupper(trim($compte['Sexe'] ?? ''));

            if ($sexe === 'M') {
                $libelleGenre = 'Hommes';
            } elseif ($sexe === 'F') {
                $libelleGenre = 'Femmes';
            } else {
                $libelleGenre = 'Autre / non renseigné';
            }

            foreach ($genres as &$genre) {
                if ($genre['libelle'] === $libelleGenre) {
                    $genre['total']++;

                    if ($aVote) {
                        $genre['votants']++;
                    }

                    break;
                }
            }

            unset($genre);

            $dateNaissance = $compte['Date_Naissance'] ?? null;

            if (empty($dateNaissance)) {

                $trancheAge = '65 ans et plus';

            } else {

                try {

                    $naissance = new DateTimeImmutable($dateNaissance);

                    if ($naissance > $aujourdHui) {
                        $trancheAge = '18-24 ans';
                    } else {

                        $age = $naissance->diff($aujourdHui)->y;

                        if ($age < 25) {
                            $trancheAge = '18-24 ans';
                        } elseif ($age < 35) {
                            $trancheAge = '25-34 ans';
                        } elseif ($age < 50) {
                            $trancheAge = '35-49 ans';
                        } elseif ($age < 65) {
                            $trancheAge = '50-64 ans';
                        } else {
                            $trancheAge = '65 ans et plus';
                        }
                    }

                } catch (Exception $e) {
                    $trancheAge = '65 ans et plus';
                }
            }

            $tranchesAge[$trancheAge]['total']++;

            if ($aVote) {
                $tranchesAge[$trancheAge]['votants']++;
            }
        }

        unset($electeurs, $informationsComptes, $identifiants);

    } while ($nombreElecteurs === $tailleLot);

    $ages = [];

    foreach ($tranchesAge as $libelle => $valeurs) {
        $ages[] = ['libelle' => $libelle] + $valeurs;
    }

    $partis = [];

    if ($codesCommunes === null || $codesCommunes !== []) {

        $pdoElection = db_connect('DBElection');

        $requetePartis = $pdoElection->prepare("
            SELECT
                CASE
                    WHEN attribution.nombre_partis = 1
                        THEN COALESCE(pp.Nom_Parti_Politique, 'Parti non renseigné')
                    ELSE 'Listes plurielles ou sans attribution'
                END AS libelle,
                SUM(l.Nombre_Votes_Tour_1) AS votes
            FROM liste_candidats_communes l
            LEFT JOIN (
                SELECT
                    id_Liste,
                    COUNT(DISTINCT id_Parti_Politique) AS nombre_partis,
                    MIN(id_Parti_Politique) AS id_Parti_Politique
                FROM candidats
                GROUP BY id_Liste
            ) attribution ON attribution.id_Liste = l.id_Liste
            LEFT JOIN parti_politique pp
                ON pp.id_Parti_Politique = attribution.id_Parti_Politique
            WHERE l.Nombre_Votes_Tour_1 IS NOT NULL
            " . ($codesCommunes === null
                ? ''
                : 'AND l.Code_INSEE_Commune IN (' . $placeholders . ')') . "
            GROUP BY libelle
            ORDER BY votes DESC
        ");

        $requetePartis->execute($codesCommunes ?? []);

        $partis = array_map(
            static function (array $ligne): array {
                return [
                    'libelle' => $ligne['libelle'],
                    'votes' => (int) $ligne['votes']
                ];
            },
            $requetePartis->fetchAll(PDO::FETCH_ASSOC)
        );

        $totalVotesPartis = array_sum(array_column($partis, 'votes'));

        foreach ($partis as &$parti) {
            $parti['pourcentage'] = $totalVotesPartis > 0
                ? ($parti['votes'] / $totalVotesPartis) * 100
                : 0;
        }

        unset($parti);
    }

    foreach ($genres as &$genre) {
        $genre['pourcentage'] = $genre['total'] > 0
            ? ($genre['votants'] / $genre['total']) * 100
            : 0;
    }

    unset($genre);

    foreach ($ages as &$age) {
        $age['pourcentage'] = $age['total'] > 0
            ? ($age['votants'] / $age['total']) * 100
            : 0;
    }

    unset($age);

    return [
        'total' => $total,
        'votants' => $votants,
        'pourcentage' => $total > 0 ? ($votants / $total) * 100 : 0,
        'genres' => $genres,
        'ages' => $ages,
        'partis' => $partis
    ];
}


if (($_GET['action'] ?? '') === 'stats') {

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    $niveau = $_GET['niveau'] ?? '';
    $identifiant = $_GET['id'] ?? '';
    $codesSelectionnes = [];

    if (!in_array($niveau, ['france', 'region', 'departement', 'commune', 'communes'], true)
        || !is_string($identifiant)) {

        http_response_code(400);
        echo json_encode(['error' => 'Territoire invalide.']);
        exit;
    }

    $identifiant = trim($identifiant);

    if ($niveau === 'communes') {

        $donnees = json_decode(file_get_contents('php://input'), true);

        $codesSelectionnes = is_array($donnees)
            ? ($donnees['communes'] ?? null)
            : null;

        if (!is_array($codesSelectionnes) || count($codesSelectionnes) > 50000) {
            http_response_code(400);
            echo json_encode(['error' => 'Liste de communes invalide.']);
            exit;
        }

        foreach ($codesSelectionnes as $code) {
            if (!is_string($code) || !preg_match('/^[A-Za-z0-9]{5}$/D', $code)) {
                http_response_code(400);
                echo json_encode(['error' => 'Code INSEE invalide.']);
                exit;
            }
        }

        $codesSelectionnes = array_values(array_unique($codesSelectionnes));

    } elseif ($niveau !== 'france' && $identifiant === '') {

        http_response_code(400);
        echo json_encode(['error' => 'Territoire invalide.']);
        exit;
    }

    try {

        echo json_encode(
            calculerStatistiques($niveau, $identifiant, $codesSelectionnes)
        );

    } catch (PDOException | RuntimeException $e) {

        error_log('Erreur de chargement des statistiques : ' . $e->getMessage());

        http_response_code(500);
        echo json_encode(['error' => 'Impossible de charger les statistiques.']);
    }

    exit;
}


$statistiques = calculerStatistiques('france');
$pourcentage = $statistiques['pourcentage'];
