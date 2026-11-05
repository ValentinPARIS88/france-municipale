<?php

function getDatabaseConnection(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $configurationPath = __DIR__ . '/../.env';
    $configuration = [];

    if (is_file($configurationPath)) {
        $parsedConfiguration = parse_ini_file($configurationPath, false, INI_SCANNER_RAW);

        if ($parsedConfiguration === false) {
            throw new RuntimeException('Le fichier .env ne peut pas être lu.');
        }

        $configuration = $parsedConfiguration;
    }

    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $name) {
        $environmentValue = getenv($name);

        if ($environmentValue !== false) {
            $configuration[$name] = $environmentValue;
        }
    }

    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $name) {
        if (!array_key_exists($name, $configuration)) {
            throw new RuntimeException('La configuration de la base de données est incomplète.');
        }
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $configuration['DB_HOST'],
        $configuration['DB_NAME']
    );

    $connection = new PDO(
        $dsn,
        $configuration['DB_USER'],
        $configuration['DB_PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $connection;
}
?>
