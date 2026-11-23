<?php
session_start();
require __DIR__ . '/../assets/inc/perms_script.php';
require __DIR__ . '/../assets/inc/hash.php';
require __DIR__ . '/../assets/inc/login_script.php';
require __DIR__ . '/../assets/inc/signup_script.php';
?>
<!DOCTYPE html>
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
        <script src="/france-municipale/assets/js/login err.js" dynamic_err></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>

        <main>
            <?php require __DIR__ . '/../parts/part_login.php'; ?>
            <?php require __DIR__ . '/../parts/part_signup.php'; ?>
            <?php require __DIR__ . '/../parts/part_mdpo.php'; ?>
            <script>
                showDiv("login");
            </script>
            <p class="err" id="err"></p>
        </main>
        <?php if (isset($login_error)) : ?>
        <script>
            setErr(<?= json_encode($login_error) ?>);
            showDiv("login");
        </script>
        <?php endif; ?>
        <?php if (isset($signup_error)) : ?>
        <script>
            setErr(<?= json_encode($signup_error) ?>);
            showDiv("signup");
        </script>
        <?php endif; ?>
    </body>
</html>