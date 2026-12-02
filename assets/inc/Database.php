<?php

class Database
{
    private PDO $connection;

    private static bool $envLoaded = false;

    public function __construct(string $compte = 'DBCarte')
    {
        if (!self::$envLoaded) {
            $this->loadEnv();
            self::$envLoaded = true;
        }

        $comptes = [
            'DBCarte' => [
                'prefix' => 'DB_MAIN',
                'user' => 'DB_MAIN_DBCARTE_USER',
                'password' => 'DB_MAIN_DBCARTE_PASSWORD'
            ],
            'DBLogin' => [
                'prefix' => 'DB_MAIN',
                'user' => 'DB_MAIN_DBLOGIN_USER',
                'password' => 'DB_MAIN_DBLOGIN_PASSWORD'
            ],
            'DBElections' => [
                'prefix' => 'DB_MAIN',
                'user' => 'DB_MAIN_DBELECTIONS_USER',
                'password' => 'DB_MAIN_DBELECTIONS_PASSWORD'
            ],
            'DBTerritoire' => [
                'prefix' => 'DB_MAIN',
                'user' => 'DB_MAIN_DBTERRITOIRE_USER',
                'password' => 'DB_MAIN_DBTERRITOIRE_PASSWORD'
            ],
            'DBVote' => [
                'prefix' => 'DB_VOTE',
                'user' => 'DB_VOTE_DBVOTE_USER',
                'password' => 'DB_VOTE_DBVOTE_PASSWORD'
            ],
            'DBDepouillement' => [
                'prefix' => 'DB_VOTE',
                'user' => 'DB_VOTE_DBDEPOUILLEMENT_USER',
                'password' => 'DB_VOTE_DBDEPOUILLEMENT_PASSWORD'
            ]
        ];

        if (!isset($comptes[$compte])) {
            throw new InvalidArgumentException("Compte de base de données inconnu : $compte");
        }

        $configuration = $comptes[$compte];
        $prefix = $configuration['prefix'];

        $host = $_ENV[$prefix . '_HOST'] ?? '127.0.0.1';
        $port = $_ENV[$prefix . '_PORT'] ?? '3306';
        $database = $_ENV[$prefix . '_NAME'] ?? '';
        $charset = $_ENV[$prefix . '_CHARSET'] ?? 'utf8mb4';

        $user = $_ENV[$configuration['user']] ?? '';
        $password = $_ENV[$configuration['password']] ?? '';


        try {
            $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=$charset";

            $this->connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            
            throw new RuntimeException("Impossible de se connecter à la base de données.", 0, $e);
        }
    }

    private function loadEnv(): void
    {
        $fichierEnv = dirname(__DIR__, 2) . '/.env';

        if (!file_exists($fichierEnv)) {
            throw new RuntimeException("Le fichier .env est introuvable.");
        }

        $lignes = file($fichierEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lignes as $ligne) {
            $ligne = trim($ligne);

            if ($ligne === '' || str_starts_with($ligne, '#')) {
                continue;
            }

            if (!str_contains($ligne, '=')) {
                continue;
            }

            [$cle, $valeur] = explode('=', $ligne, 2);

            $cle = trim($cle);
            $valeur = trim($valeur);

            if (
                strlen($valeur) >= 2 &&
                (
                    ($valeur[0] === '"' && $valeur[strlen($valeur) - 1] === '"') ||
                    ($valeur[0] === "'" && $valeur[strlen($valeur) - 1] === "'")
                )
            ) {
                $valeur = substr($valeur, 1, -1);
            }

            $_ENV[$cle] = $valeur;
        }
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}