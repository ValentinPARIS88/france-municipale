<?php require __DIR__ . '/../assets/inc/systeme_stats.php'; ?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carte — France Municipale</title>

        <script>
            (() => {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            })();
        </script>

        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/carte.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">

        <script src="/france-municipale/assets/js/theme.js" defer></script>
        <script src="/france-municipale/assets/js/carte.js" defer></script>
        <script src="/france-municipale/assets/js/stats.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <main class="carte-main">
            <section class="carte-info">
                <article>
                    <div class="carte-entete">
                        <h1 id="carte-titre" class="carte-titre">France</h1>
                        <div class="carte-recherche">
                            <input type="text" id="recherche-commune" class="recherche-commune" placeholder="Rechercher une commune ou un code INSEE..." autocomplete="off">
                            <div id="resultats-recherche" class="resultats-recherche"></div>
                        </div>
                        <button type="button" id="retour-carte" class="retour-carte">
                            Retour
                        </button>
                    </div>
                    <div class="carte-info-contenu">
                        <span id="carte-contenu" class="carte-contenu"></span>
                        <div id="informations-commune" class="carte-informations">
                            <div class="carte-info-card carte-info-nom">
                                <h3 class="carte-info-titre">Nom</h3>
                                <p id="info-nom" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Code INSEE</h3>
                                <p id="info-insee" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Population</h3>
                                <p id="info-population" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Maire</h3>
                                <p id="info-maire" class="carte-info-valeur"></p>
                            </div>
                            <div class="carte-info-card">
                                <h3 class="carte-info-titre">Nombre de sièges municipaux</h3>
                                <p id="info-sieges" class="carte-info-valeur"></p>
                            </div>
                        </div>
                    </div>
                </article>
            </section>
            <section class = "stat">
                <div class="stat-container">
                    <h2 id="stat-votes">Proportion d'électeurs votants :</h2>
                    <div class="progress-wrapper">
                        <progress class="stat-progress" value="<?= htmlspecialchars((string) $pourcentage, ENT_QUOTES, 'UTF-8') ?>" max="100" aria-labelledby="stat-votes"></progress>
                        <span class="progress-text"><?= number_format($pourcentage, 2, ',', ' ') ?>%</span>
                    </div>
                    <h3 id="stat-votant">
                        <?= number_format($statistiques['votants'], 0, ',', ' ') ?>
                        /
                        <?= number_format($statistiques['total'], 0, ',', ' ') ?>
                    </h3>
                    <h2 id="stat-genre">Répartition des électeurs par genre :</h2>
                    <div id="stat-genre-valeurs" class="stat-repartitions">
                        <?php foreach ($statistiques['genres'] as $genre): ?>
                            <div class="stat-repartition">
                                <span><?= htmlspecialchars($genre['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= number_format($genre['votants'], 0, ',', ' ') ?> / <?= number_format($genre['total'], 0, ',', ' ') ?> (<?= number_format($genre['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                <progress value="<?= htmlspecialchars((string) $genre['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Participation des <?= htmlspecialchars($genre['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <h2 id="stat-age">Répartition des électeurs par tranche d'âge :</h2>
                    <div id="stat-age-valeurs" class="stat-repartitions">
                        <?php foreach ($statistiques['ages'] as $age): ?>
                            <div class="stat-repartition">
                                <span><?= htmlspecialchars($age['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= number_format($age['votants'], 0, ',', ' ') ?> / <?= number_format($age['total'], 0, ',', ' ') ?> (<?= number_format($age['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                <progress value="<?= htmlspecialchars((string) $age['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Participation <?= htmlspecialchars($age['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <h2 id="stat-partis">Répartition des votes selon les partis (premier tour) :</h2>
                    <div id="stat-partis-valeurs" class="stat-repartitions">
                        <?php if ($statistiques['partis'] === []): ?>
                            <p>Aucun résultat disponible.</p>
                        <?php else: ?>
                            <?php foreach ($statistiques['partis'] as $parti): ?>
                                <div class="stat-repartition">
                                    <span><?= htmlspecialchars($parti['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <strong><?= number_format($parti['votes'], 0, ',', ' ') ?> voix (<?= number_format($parti['pourcentage'], 2, ',', ' ') ?> %)</strong>
                                    <progress value="<?= htmlspecialchars((string) $parti['pourcentage'], ENT_QUOTES, 'UTF-8') ?>" max="100" aria-label="Résultat <?= htmlspecialchars($parti['libelle'], ENT_QUOTES, 'UTF-8') ?>"></progress>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
        <?php require __DIR__ . '/../parts/part_footer.php'; ?>
    </body>
</html>