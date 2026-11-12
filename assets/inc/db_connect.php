<?php
    require_once __DIR__ . '/../../vendor/autoload.php';

    function load_env(): void
    {
        $fichier = __DIR__ . '/../../.env';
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

    function db_connect() {
        load_env();
        $base = $_ENV['DB_MAIN_NAME'];
        $server = $_ENV['DB_MAIN_HOST'];
        $user = $_ENV['DB_MAIN_DBELECTION_USER'];
        $mdp = $_ENV['DB_MAIN_DBELECTION_PASSWORD'];

        $dsn="mysql:dbname=". $base .";host=". $server; 
        try{ 
            $connexion=new PDO($dsn, $user , $mdp); 
            $connexion->exec("set names utf8"); //Support utf8
        } 
        catch(PDOException $e){ 
            printf("Échec de la connexion: %s\n", $e->getMessage()); 
            exit(); 
        } 
        return $connexion; 
    }
?>