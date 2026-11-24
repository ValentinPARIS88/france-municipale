<?php

$roles = $_SESSION['roles'] ?? [];

$config_parts = [

    'COMMUN' => [
        'parts_devenir_candidats.php'
    ],

    'ELECTEUR' => [
    ],

    'CANDIDAT' => [
    ],

    'MAIRIE' => [
    ],

    'MINISTERE' => [
    ],

    'TRIBUNAL' => [
    ],

    'MAINTENANCE' => [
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
                require_once __DIR__ . '/../parts/' . $part;
                $parts_chargees[] = $part;
            }

        }
    }
}