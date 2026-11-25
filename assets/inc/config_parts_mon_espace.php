<?php

$roles = $_SESSION['roles'] ?? [];

$config_parts = [

    'COMMUN' => [
        'parts_ME_devenir_candidats.php'
    ],

    'ELECTEUR' => [
    ],

    'CANDIDAT' => [
    ],

    'MAIRIE' => [
        'parts_ME_gestion_politique.php'
    ],

    'MINISTERE' => [
        'parts_ME_gestion_politique.php'
    ],

    'TRIBUNAL' => [
        'parts_ME_gestion_politique.php'
    ],

    'MAINTENANCE' => [
        'parts_ME_gestion_politique.php'
    ],

];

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

            if (!in_array($part, $parts_chargees, true)) {
                require_once __DIR__ . '/../../parts/' . $part;
                $parts_chargees[] = $part;
            }

        }
    }
}