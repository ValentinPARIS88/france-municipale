<?php

require_once __DIR__ . '/../classes/Database.php';

function db_connect(string $compte = 'DBCarte'): PDO
{
    $database = new Database($compte);

    return $database->getConnection();
}