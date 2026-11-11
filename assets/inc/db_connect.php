<?php
    require_once __DIR__ . '/../../vendor/autoload.php';

    function db_connect() {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../..");
        $dotenv->load();
        $base = $_ENV['DB_MAIN_NAME'];
        $server = $_ENV['DB_MAIN_HOST'];
        $user = $_ENV['DB_USER'];
        $mdp = $_ENV['DB_PASSWORD'];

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