<div id="login">
    <h1>Se connecter</h1>
    <h2>Connectez-vous à votre compte France Municipale pour accéder à vos services</h2>
    <p class="err" id="err_login"></p>
    <form class="auth-form" data-action="login" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <h2>Connexion</h2>
        <label>
            Identifiant Unique
            <input name="id" type="number" placeholder="Entrez votre identifiant" required>
        </label>
        <label class="mdp">
            Mot de Passe
            <input name="mdp" type="password" placeholder="Entrez votre mot de passe" required>
        </label>
        <input type="hidden" name="action" value="login">
        <div class="form-actions">
            <a href="#" onclick='setErr("");showDiv("mdpo");'>Mot de Passe oublié</a>
            <button class="login-submit" type="submit">Se connecter</button>
        </div>
    </form>
    <p>Pas encore inscrit ? <a href="#" onclick='setErr("");showDiv("signup");'>Créer un compte</a></p>
</div>