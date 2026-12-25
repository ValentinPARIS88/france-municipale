<?php
session_start();
if (!isset($_SESSION['compte']['id_Compte'])) {
    header("Location: /france-municipale/connexion");
    exit;
}
$roles = $_SESSION['roles'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mon espace — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/mon-espace.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
        <script src="/france-municipale/assets/js/search elec.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <main class="mon-espace">
            <?php require_once __DIR__ . '/../assets/inc/config_parts_mon_espace.php'; ?>
        </main>
        <?php require __DIR__ . '/../parts/part_footer.php'; ?>
    </body>
</html>