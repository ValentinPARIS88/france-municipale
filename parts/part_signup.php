<div id = "signup">
    <h1>S'inscrire</h1>
    <h2>Créez un compte France Municipale pour accéder aux services</h2>
    <p class = "err" id = "err_signup"></p>
    <form class="auth-form" data-action="signup" action="/france-municipale/connexion" method="post">
        <h2>Inscription</h2>
        <label>Nom<input name="nom" type="text" required></label>
        <label>Prénom<input name="prenom" type="text" required></label>
        <p>Genre</p>
        <div class="genre">
            <input class="genre_signup" type="radio" id="m" name="genre" value="m"required>
            <label for="m">M</label>
            <input class="genre_signup" type="radio" id="f" name="genre" value="f">
            <label for="f">F</label>
            <input class="genre_signup" type="radio" id="x" name="genre" value="x">
            <label for="x">X</label>
        </div>
        <label>Date de Naissance<input name="date" type="date" required></label>
        <label>Identifiant Unique<input name="id" type="number" required></label>
        <label>Mot de Passe<input name="mdp" type="password" required></label>
        <label>Confirmer Mot de Passe<input name="cmdp" type="password" required></label>
        <input type="hidden" name="action" value="signup">
        <div class="form-actions">
            <button class="signup-submit" type="submit">S'inscrire</button>
        </div>
    </form>
    <p>Déjà inscrit ? <a href="#" onclick='setErr("");showDiv("login");'>Se connecter</a></p>
</div>