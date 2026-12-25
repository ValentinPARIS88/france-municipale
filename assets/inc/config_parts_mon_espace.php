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
        'part_ME_gestion_elections.php',
        'part_ME_gestion_citoyens.php',
        'part_ME_messagerie.php',
    ],

    'MINISTERE' => [
        'part_ME_gestion_politique.php',
        'part_ME_carte.php',
        'part_ME_gestion_elections_nationale.php',
        'part_ME_gestion_compte.php',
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
        'part_ME_gestion_compte.php',
    ],

];

$parts_autorisees = [];

foreach ($config_parts as $condition => $parts) {
    $roles_requis = explode('|', $condition);

    if ($condition === 'COMMUN' || !empty(array_intersect($roles_requis, $roles))) {
        foreach ($parts as $part) {
            if ($part === 'part_ME_devenir_candidats.php' && in_array('CANDIDAT', $roles, true)) {
                continue;
            }

            $parts_autorisees[] = $part;
        }
    }
}

$menu_espace = [
    [
        'titre' => 'Mon compte',
        'ordre' => 1,
        'sous_menus' => [
            ['titre' => 'Gestion du compte', 'part' => 'part_ME_gestion_compte.php'],
        ],
    ],
    [
        'titre' => 'Candidature',
        'ordre' => 2,
        'sous_menus' => [
            ['titre' => 'Devenir candidat', 'part' => 'part_ME_devenir_candidats.php'],
            ['titre' => 'Gérer ma candidature', 'part' => 'part_ME_gerer_candidats.php'],
            ['titre' => 'Gérer les listes', 'part' => 'part_ME_gerer_listes_candidats.php'],
            ['titre' => 'Gestion générale des listes', 'part' => 'part_ME_gerer_listes_candidats_generale.php'],
        ],
    ],
    [
        'titre' => 'Élections',
        'ordre' => 3,
        'sous_menus' => [
            ['titre' => 'Voter', 'part' => 'part_ME_vote.php'],
            ['titre' => 'Gestion des élections', 'part' => 'part_ME_gestion_elections.php'],
            ['titre' => 'Gestion nationale', 'part' => 'part_ME_gestion_elections_nationale.php'],
            ['titre' => 'Gestion judiciaire', 'part' => 'part_ME_gestion_elections_justice.php'],
        ],
    ],
    [
        'titre' => 'Gestion politique',
        'ordre' => 4,
        'sous_menus' => [
            ['titre' => 'Gestion politique', 'part' => 'part_ME_gestion_politique.php'],
        ],
    ],
    [
        'titre' => 'Citoyens',
        'ordre' => 5,
        'sous_menus' => [
            ['titre' => 'Gestion des citoyens', 'part' => 'part_ME_gestion_citoyens.php'],
            ['titre' => 'Gestion générale des citoyens', 'part' => 'part_ME_gestion_citoyens_generale.php'],
        ],
    ],
    [
        'titre' => 'Carte',
        'ordre' => 6,
        'sous_menus' => [
            ['titre' => 'Carte', 'part' => 'part_ME_carte.php'],
        ],
    ],
    [
        'titre' => 'Communication',
        'ordre' => 7,
        'sous_menus' => [
            ['titre' => 'Messagerie', 'part' => 'part_ME_messagerie.php'],
            ['titre' => 'Support', 'part' => 'part_ME_support.php'],
        ],
    ],
];

usort($menu_espace, fn($a, $b) => $a['ordre'] <=> $b['ordre']);

$menu_visible = [];

foreach ($menu_espace as $menu) {
    $sous_menus_visibles = [];

    foreach ($menu['sous_menus'] as $sous_menu) {
        $part_autorisee = in_array($sous_menu['part'], $parts_autorisees, true);

        if ($part_autorisee) {
            $sous_menus_visibles[] = $sous_menu;
        }
    }

    if (!empty($sous_menus_visibles)) {
        $menu['sous_menus'] = $sous_menus_visibles;
        $menu_visible[] = $menu;
    }
}

$parts_menu = [];

foreach ($menu_visible as $menu) {
    foreach ($menu['sous_menus'] as $sous_menu) {
        $parts_menu[] = $sous_menu['part'];
    }
}

$noms_parts = [];

foreach ($menu_visible as $menu) {
    foreach ($menu['sous_menus'] as $sous_menu) {
        $noms_parts[str_replace(' ', '_', $sous_menu['titre'])] = $sous_menu['part'];
    }
}

$nom_part_active = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$part_active = $nom_part_active === 'mon_espace' ? '' : ($noms_parts[$nom_part_active] ?? '');
?>

<div class="mon-espace-layout">
    <aside class="mon-espace-menu">
        <h2><a href="/france-municipale/mon-espace">Mon espace</a></h2>
        <?php foreach ($menu_visible as $menu): ?>
            <details class="mon-espace-menu-groupe" <?= in_array($part_active, array_column($menu['sous_menus'], 'part'), true) ? 'open' : '' ?>>
                <summary><?= htmlspecialchars($menu['titre'], ENT_QUOTES, 'UTF-8') ?></summary>
                <nav>
                    <?php foreach ($menu['sous_menus'] as $sous_menu): ?>
                        <a href="/france-municipale/mon-espace/<?= urlencode(str_replace(' ', '_', $sous_menu['titre'])) ?>" class="<?= $part_active === $sous_menu['part'] ? 'actif' : '' ?>"><?= htmlspecialchars($sous_menu['titre'], ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                </nav>
            </details>
        <?php endforeach; ?>
    </aside>
    <section class="mon-espace-contenu">
        <?php if ($part_active !== ''): ?>
            <?php require __DIR__ . '/../../parts/' . $part_active; ?>
        <?php else: ?>
            <h1>Mon espace</h1>
            <p>Bienvenue dans votre espace personnel France Municipale.</p>
        <?php endif; ?>
    </section>
</div>