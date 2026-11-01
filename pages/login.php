<!Doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <?php require __DIR__ . '/../parts/part_login.php'; ?>
        <?php require __DIR__ . '/../parts/part_signup.php'; ?>
        <?php require __DIR__ . '/../parts/part_mdpo.php'; ?>
        <script>
            function showDiv(toShow) {
                let loginDiv = document.getElementById("login");
                let signupDiv = document.getElementById("signup");
                let mdpoDiv = document.getElementById("mdpo");
                if(toShow === "mdpo") {
                    loginDiv.style.display = 'none';
                    signupDiv.style.display = 'none';
                    mdpoDiv.style.display = '';
                } else if(toShow === "signup") {
                    loginDiv.style.display = 'none';
                    signupDiv.style.display = '';
                    mdpoDiv.style.display = 'none';
                } else {
                    loginDiv.style.display = '';
                    signupDiv.style.display = 'none';
                    mdpoDiv.style.display = 'none';
                }
            }
            showDiv("login");
        </script>
    </body>
</html>