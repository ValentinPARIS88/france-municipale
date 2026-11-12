<!Doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/login.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
        <script src="/france-municipale/assets/js/login divs.js" dynamic_div></script>
    </head>
    <body>
        <header>
            <a href="/france-municipale/" aria-label="Accueil France Municipale">
                <img src="assets/img/logo/logo_light.png" alt="" class="site-logo">
                <span>FRANCE<br>MUNICIPALE</span>
            </a>
        </header>
        <?php require __DIR__ . '/../parts/part_login.php'; ?>
        <?php require __DIR__ . '/../parts/part_signup.php'; ?>
        <?php require __DIR__ . '/../parts/part_mdpo.php'; ?>
        <script>
            showDiv("login");
        </script>
    </body>
</html>