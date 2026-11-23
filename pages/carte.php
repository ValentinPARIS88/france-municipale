<?php

require_once __DIR__ . '/../assets/inc/db_connect.php';

function calculerStatistiques(
    string $niveau,
    string $identifiant = '',
    array $codesSelectionnes = []
): array
{
    $pdoElecteurs = db_connect('DBLoginPermission');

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
                $rechercheCommunes->fetchAll(),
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
        INNER JOIN compte c ON c.id_Compte = e.id_Compte
        $where
    ");
    $requete->execute($parametres);
    $resultat = $requete->fetch();
    $total = (int) $resultat['total'];
    $votants = (int) $resultat['votants'];

    $requeteGenres = $pdoElecteurs->prepare("
        SELECT
            CASE
                WHEN UPPER(c.Sexe) = 'M' THEN 'Hommes'
                WHEN UPPER(c.Sexe) = 'F' THEN 'Femmes'
                ELSE 'Autre / non renseigné'
            END AS libelle,
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN e.a_vote = 1 THEN 1 ELSE 0 END), 0) AS votants
        FROM compte_electeur e
        INNER JOIN compte c ON c.id_Compte = e.id_Compte
        $where
        GROUP BY libelle
    ");
    $requeteGenres->execute($parametres);
    foreach ($requeteGenres->fetchAll() as $ligne) {
        foreach ($genres as &$genre) {
            if ($genre['libelle'] === $ligne['libelle']) {
                $genre['total'] = (int) $ligne['total'];
                $genre['votants'] = (int) $ligne['votants'];
                break;
            }
        }
        unset($genre);
    }

    $expressionAge = "
        CASE
            WHEN TIMESTAMPDIFF(YEAR, c.Date_Naissance, CURDATE()) < 25 THEN '18-24 ans'
            WHEN TIMESTAMPDIFF(YEAR, c.Date_Naissance, CURDATE()) < 35 THEN '25-34 ans'
            WHEN TIMESTAMPDIFF(YEAR, c.Date_Naissance, CURDATE()) < 50 THEN '35-49 ans'
            WHEN TIMESTAMPDIFF(YEAR, c.Date_Naissance, CURDATE()) < 65 THEN '50-64 ans'
            ELSE '65 ans et plus'
        END
    ";
    $requeteAges = $pdoElecteurs->prepare("
        SELECT
            $expressionAge AS libelle,
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN e.a_vote = 1 THEN 1 ELSE 0 END), 0) AS votants
        FROM compte_electeur e
        INNER JOIN compte c ON c.id_Compte = e.id_Compte
        $where
        GROUP BY libelle
    ");
    $requeteAges->execute($parametres);
    foreach ($requeteAges->fetchAll() as $ligne) {
        $tranchesAge[$ligne['libelle']] = [
            'total' => (int) $ligne['total'],
            'votants' => (int) $ligne['votants']
        ];
    }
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
            $requetePartis->fetchAll()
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

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carte — France Municipale</title>
        <script>
            (() => {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            })();
        </script>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/carte.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
        <script src="/france-municipale/assets/js/carte.js" defer></script>
        <script src="/france-municipale/assets/js/stats.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <main class="carte-main">
            <section class="carte-info">
                <article>
                    <div class="carte-entete">
                        <h1 id="carte-titre" class="carte-titre">France</h1>
                        <div class="carte-recherche">
                            <input type="text" id="recherche-commune" class="recherche-commune" placeholder="Rechercher une commune ou un code INSEE..." autocomplete="off">
                            <div id="resultats-recherche" class="resultats-recherche"></div>
                        </div>
                        <button type="button" id="retour-carte" class="retour-carte">
                            Retour
                        </button>
                    </div>
                    <div class="carte-info-contenu">
                        <span id="carte-contenu" class="carte-contenu"></span>
                        <div id="informations-commune" class="carte-informations">
                            <div class="carte-info-card carte-info-nom">
                                <h3 class="carte-info-titre">Nom</h3>
                                <p id="info-nom" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Code INSEE</h3>
                                <p id="info-insee" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Population</h3>
                                <p id="info-population" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Maire</h3>
                                <p id="info-maire" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Nombre de sièges municipaux</h3>
                                <p id="info-sieges" class="carte-info-valeur"></p>
                            </div>
                        </div>
                    </div>
                </article>
            </section>
            <section class = "stat">
                <div class="stat-container">
                    <h2 id="stat-votes">Proportion d'électeurs votants :</h2>
                    <div class="progress-wrapper">
                        <progress class="stat-progress" value="<?= htmlspecialchars((string) $pourcentage, ENT_QUOTES, 'UTF-8') ?>" max="100" aria-labelledby="stat-votes"></progress>
                        <span class="progress-text"><?= number_format($pourcentage, 2, ',', ' ') ?>%</span>
                    </div>
                    <h3 id="stat-votant">
                        <?= number_format($statistiques['votants'], 0, ',', ' ') ?>
                        /
                        <?= number_format($statistiques['total'], 0, ',', ' ') ?>
                    </h3>
                    <h2 id="stat-genre">Répartition des électeurs par genre :</h2>
                    <div id="stat-genre-valeurs" class="stat-repartitions">
                        <?php foreach ($statistiques['genres'] as $genre): ?>
                            <div class="stat-repartition">
                                <span><?= htmlspecialchars($genre['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= number_format($genre['votants'], 0, ',', ' ') ?> / <?= number_format($genre['total'], 0, ',', ' ') ?> (<?= number_format($genre['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                <progress value="<?= htmlspecialchars((string) $genre['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Participation des <?= htmlspecialchars($genre['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <h2 id="stat-age">Répartition des électeurs par tranche d'âge :</h2>
                    <div id="stat-age-valeurs" class="stat-repartitions">
                        <?php foreach ($statistiques['ages'] as $age): ?>
                            <div class="stat-repartition">
                                <span><?= htmlspecialchars($age['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= number_format($age['votants'], 0, ',', ' ') ?> / <?= number_format($age['total'], 0, ',', ' ') ?> (<?= number_format($age['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                <progress value="<?= htmlspecialchars((string) $age['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Participation <?= htmlspecialchars($age['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <h2 id="stat-partis">Répartition des votes selon les partis (premier tour) :</h2>
                    <div id="stat-partis-valeurs" class="stat-repartitions">
                        <?php if ($statistiques['partis'] === []): ?>
                            <p>Aucun résultat disponible.</p>
                        <?php else: ?>
                            <?php foreach ($statistiques['partis'] as $parti): ?>
                                <div class="stat-repartition">
                                    <span><?= htmlspecialchars($parti['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <strong><?= number_format($parti['votes'], 0, ',', ' ') ?> voix (<?= number_format($parti['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                    <progress value="<?= htmlspecialchars((string) $parti['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Résultat <?= htmlspecialchars($parti['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
        <?php require __DIR__ . '/../parts/part_footer.php'; ?>
    </body>
</html>