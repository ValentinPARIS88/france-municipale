<?php

$roles = $_SESSION['roles'] ?? [];

$config_parts = [

    'COMMUN' => [
        'part_ME_devenir_candidats.php',
    ],

    'ELECTEUR' => [
        'part_ME_vote.php',
    ],

    'CANDIDAT' => [
        'part_ME_gerer_candidats.php'
    ],

    'MAIRIE' => [
        'part_ME_gestion_politique.php',
        'part_ME_gerer_listes_candidats.php',
        'part_ME_gerer_election.php',
        'part_ME_gestion_elections.php',
        'part_ME_gestion_citoyens.php',
        'part_ME_messagerie.php',
    ],

    'MINISTERE' => [
        'part_ME_gestion_politique.php',
        'part_ME_carte.php',
        'part_ME_gestion_elections_nationale.php',
        'part_ME_gestion_mairie.php',
        'part_ME_gestion_maintenance.php',
    ],

    'TRIBUNAL' => [
        'part_ME_gestion_politique.php',
        'part_ME_gestion_elections_justice.php',
    ],

    'MAINTENANCE' => [
        'part_ME_gestion_politique.php',
        'part_ME_carte.php',
        'part_ME_gestion_elections_nationale.php',
        'part_ME_carte.php',
        'part_ME_gerer_listes_candidats_generale.php',
        'part_ME_gestion_citoyens_generale.php',
        'part_ME_support.php',
        'part_ME_gestion_mairie.php',
        'part_ME_gestion_ministere.php',
        'part_ME_gestion_justice.php',
        'part_ME_gestion_maintenance.php',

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

                if ($part === 'part_ME_devenir_candidats.php' && in_array('CANDIDAT', $roles, true)) {
                    continue;
                }

                require_once __DIR__ . '/../../parts/' . $part;
                $parts_chargees[] = $part;
            }

        }
    }
}