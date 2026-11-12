<?php
// #region chargement .env
function load_env(): void
{
    $fichier = dirname(__DIR__, 2) . '/.env';
    if (!file_exists($fichier)) {
        throw new RuntimeException("Fichier .env introuvable.");
    }
    $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lignes as $ligne) {
        $ligne = trim($ligne);
        if (str_starts_with($ligne, '#')) {
            continue;
        }
        if (!str_contains($ligne, '=')) {
            continue;
        }
        [$nom, $valeur] = explode('=', $ligne, 2);
        $nom = trim($nom);
        $valeur = trim($valeur);
        if (
            strlen($valeur) >= 2 &&
            (($valeur[0] === '"' && str_ends_with($valeur, '"')) ||
             ($valeur[0] === "'" && str_ends_with($valeur, "'")))
        ) {
            $valeur = substr($valeur, 1, -1);
        }
        $_ENV[$nom] = $valeur;
    }
}
load_env();
// #endregion

// #region connexion DB
function db_connect(string $compte = 'DBL'): PDO
{
    $comptes = [
        'DBL' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBL_USER',
            'password' => 'DB_MAIN_DBL_PASSWORD'
        ],

        'DBLogin' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBLOGIN_USER',
            'password' => 'DB_MAIN_DBLOGIN_PASSWORD'
        ],

        'DBLoginPermission' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBLOGINPERMISSION_USER',
            'password' => 'DB_MAIN_DBLOGINPERMISSION_PASSWORD'
        ],

        'DBElecteur' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBELECTEUR_USER',
            'password' => 'DB_MAIN_DBELECTEUR_PASSWORD'
        ],

        'DBListe' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBLISTE_USER',
            'password' => 'DB_MAIN_DBLISTE_PASSWORD'
        ],

        'DBCommune' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBCOMMUNE_USER',
            'password' => 'DB_MAIN_DBCOMMUNE_PASSWORD'
        ],

        'DBElection' => [
            'prefix' => 'DB_MAIN',
            'user' => 'DB_MAIN_DBELECTION_USER',
            'password' => 'DB_MAIN_DBELECTION_PASSWORD'
        ],

        'DBVote' => [
            'prefix' => 'DB_VOTE',
            'user' => 'DB_VOTE_DBVOTE_USER',
            'password' => 'DB_VOTE_DBVOTE_PASSWORD'
        ],

        'DBDepouillement' => [
            'prefix' => 'DB_VOTE',
            'user' => 'DB_VOTE_DEPOUILLEMENT_USER',
            'password' => 'DB_VOTE_DEPOUILLEMENT_PASSWORD'
        ]
    ];

    if (!isset($comptes[$compte])) {
        throw new InvalidArgumentException("Compte inconnu : $compte");
    }

    $config = $comptes[$compte];
    $prefix = $config['prefix'];

    $host = $_ENV[$prefix . '_HOST'];
    $port = $_ENV[$prefix . '_PORT'];
    $base = $_ENV[$prefix . '_NAME'];
    $charset = $_ENV[$prefix . '_CHARSET'];

    $user = $_ENV[$config['user']];
    $password = $_ENV[$config['password']];

    $dsn = "mysql:host=$host;port=$port;dbname=$base;charset=$charset";

    try {

        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

    } catch (PDOException $e) {

        error_log("Erreur de connexion ($compte) : " . $e->getMessage());

        throw new RuntimeException(
            "Impossible de se connecter à la base de données."
        );
    }
}
// #endregion
