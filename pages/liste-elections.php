<!Doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des élections — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
    </head>
    <body>
        <?php
            require __DIR__ . '/../parts/part_header.php';
            require __DIR__ . '/../parts/part_connect.php';
            $bdd = db_connect();
        ?>
        <h1>Liste des élections programmées</h1>
        <div class="liste">
            /*un div de classe "element" pour chaque éléction*/
        </div>
    </body>
</html>