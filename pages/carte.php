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
                    <H1 id="carte-titre" class="carte-titre">France</H1>
                    <div>
                        <button type="button" id="retour-carte" class="retour-carte">Retour</button>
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
            
        </main>
        <?php require __DIR__ . '/../parts/part_footer.php'; ?>
    </body>
</html>