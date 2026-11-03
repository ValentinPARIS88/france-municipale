<div id = "login">
    <h1>Se Connecter</h1>
    <h2>Connectez-vous à votre compte France Municipale pour accéder à vos services</h2>
    <form data-action="login">
        <h2>Connexion</h2>
        <label>Identifiant Unique<input name="id" type="number" required></label>
        <label class="mdp">Mot de Passe<input name="mpd" type="password" required></label>
        <a href="#" onclick='showDiv("mdpo");'>Mot de Passe oublié</a>
        <button class="login-submit" type="submit">Se connecter</button>
    </form>
    <p>Pas encore inscrit ? <a href="#" onclick='showDiv("signup");'>Créer un compte</a></p>
</div>