<!Doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contat — France Municipale</title>
        <link rel="stylesheet" href="/france-municipale/assets/css/root.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/style.css">
        <link rel="stylesheet" href="/france-municipale/assets/css/contact.css">
        <link rel="icon" href="/france-municipale/assets/img/logo/logo_light.png">
        <script src="/france-municipale/assets/js/theme.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <main class="contact-main">
            <section class="contact">
                <div class="contact__container">
                    <p class="contact__intro">
                        Une question ? un problème avec vos comptes ?
                        Envoyez-nous un message à l'aide du formulaire ci-dessous.
                    </p>
                    <form class="contact__form">    
                        <div class=" contact__field" >
                            <label for="contact-nom">
                                Nom </label>
                            <input type="text" id="contact-nom" name="contact-nom" autocomplete="" maxlength="100" required>
                        </div>
                        <div class=" contact__field" >
                            <label for="contact-prenom" >
                                Prénom 
                            </label>
                            <input type="text" id="contact-prénom" name="contact-prénom" autocomplete="" maxlength="100" required >
                        </div>
                        <div class=" contact__field" >
                            <label for="contact-email" >
                                Adresse e-mail 
                            </label>
                            <input type="email" id="contact-email"  name="contact-email" autocomplete="" maxlength="254" required >
                        </div>
                        <div class=" contact__field" >
                            <label for="contact-sujet" >
                                Sujet 
                            </label>
                            <input type="text" id="contact-sujet" name="contact-sujet" maxlength="150" required >
                        </div>
                        <div class=" contact__field" >
                            <label for="contact-id" >
                                id
                            </label>
                            <input type="text" id="contact-id" name="contact_id" maxlength="150" required >
                        </div>
                        <div class="contact__field">
                            <label for="">Mairie&nbsp;:</label>
                            <select name="mairie" id="mairie-select" class="contact__field">
                                <option value="">--Veuillez choisir une option--</option>
                            </select>
                        </div>
                        <div class=" contact__field">
                            <label for="contact-message" >
                                Message 
                            </label>
                            <textarea id="contact-message" name="contact_message" rows="8" maxlength="5000" required
                            ></textarea>
                        </div>
                        <div class="contact__submit" >
                            <button type="submit" >
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
        </section>
        </main>
        <?php require __DIR__ . '/../parts/part_footer.php'; ?>
    </body>
</html>