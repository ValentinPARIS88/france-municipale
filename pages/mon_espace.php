<?php session_start();
$roles = $_SESSION['roles'] ?? [];
$config_parts = require __DIR__ . '/../assets/inc/config_parts_mon_espace.php';
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des élections — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/mon-espace.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
        <script src="/france-municipale/assets/js/search elec.js" defer></script>
    </head>
    <body>
        <?php
        require __DIR__ . '/../parts/part_header.php'; 
        $parts_chargees = [];

        foreach ($config_parts as $condition => $parts) {

            if ($condition === 'COMMUN') {
                $autorise = true;
            } else {
                $roles_autorises = explode('|', $condition);
                $autorise = !empty(array_intersect($roles, $roles_autorises));
            }

            if ($autorise) {
                foreach ($parts as $part) {

                    if (!in_array($part, $parts_chargees)) {
                        require_once __DIR__ . '/../parts/' . $part;
                        $parts_chargees[] = $part;
                    }

                }
            }
        }
        ?>
    </body>
</html>