<?php
    require_once __DIR__ . '/vendor/autoload.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    $base = getenv('DB_MAIN_NAME');
    $server = getenv('DB_MAIN_HOST');
    $user = getenv('DB_USER');
    $mdp = getenv('DB_PASSWORD');

    function db_connect() {
        $dsn="mysql:dbname=".$base.";host=".$server; 
        try{ 
            $connexion=new PDO($dsn,$user,$mdp); 
            $connexion->exec("set names utf8"); //Support utf8
        } 
        catch(PDOException $e){ 
            printf("Échec de la connexion: %s\n", $e->getMessage()); 
            exit(); 
        } 
        return $connexion; 
    }
?>