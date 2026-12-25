<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$est_connecte = isset($_SESSION['compte']['id_Compte']);
if ($est_connecte && (!isset($_SESSION['csrf_deconnexion']) || !is_string($_SESSION['csrf_deconnexion']))) {
    $_SESSION['csrf_deconnexion'] = bin2hex(random_bytes(32));
}
?>
<header>
    <a href="/france-municipale/" aria-label="Accueil France Municipale">
        <img src="/france-municipale/assets/img/logo/logo_light.png" alt="" class="site-logo">
        <span>FRANCE<br>MUNICIPALE</span>
    </a>
    <div>
        <nav aria-label="Menu principal">
            <ul>
                <li>
                    <a href="liste-elections">Liste des élections</a>
                </li>
                <li>
                    <a href="carte">Carte et resultats</a>
                </li>
            </ul>
        </nav>
    </div>
    <div class="header-actions">
        <?php if ($est_connecte) : ?>
            <?php
                // Config menu
                $menu_compte = [
                    [
                        'type' => 'lien',
                        'label' => 'Mon espace',
                        'url' => '/france-municipale/mon_espace'
                    ],
                    [
                        'type' => 'deconnexion',
                        'label' => 'Déconnexion'
                    ]
                ];
            ?>
            <div class="account-dropdown">
                <details>
                    <summary class="account-dropdown-trigger">
                        <?= htmlspecialchars($_SESSION['compte']['Prenom'], ENT_QUOTES, 'UTF-8') ?>
                    </summary>
                    <ul class="account-dropdown-menu">
                        <?php foreach ($menu_compte as $element) : ?>
                            <?php if ($element['type'] === 'lien') : ?>
                                <li>
                                    <a href="<?= htmlspecialchars($element['url'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($element['label'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </li>
                            <?php elseif ($element['type'] === 'deconnexion') : ?>
                                <li>
                                    <form action="/france-municipale/" method="POST">
                                        <input type="hidden" name="action" value="deconnexion">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_deconnexion'], ENT_QUOTES, 'UTF-8') ?>"
                                        >
                                        <button type="submit" class="account-dropdown-logout">
                                            <?= htmlspecialchars($element['label'], ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    </form>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </div>
        <?php else : ?>
            <a href="/france-municipale/connexion" class="login-button">
                Connexion
            </a>
        <?php endif; ?>
        <button id="theme-toggle" class="theme-toggle" type="button" aria-label="Activer le mode sombre">
            <span aria-hidden="true">🌙</span>
        </button>
    </div>
</header>