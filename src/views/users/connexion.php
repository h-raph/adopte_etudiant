<h2 class="title">Connexion</h2>

<?php if (isset($erreur)): ?>
    <p class="error"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form class="form" action="?url=connexion-verif" method="post">
    <div class="form__field">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="email" required>
    </div>

    <div class="form__field">
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" autocomplete="current-password" required>
    </div>

    <div class="form__check">
        <input type="checkbox" id="afficher-mdp">
        <label for="afficher-mdp">Afficher le mot de passe</label>
    </div>

    <button class="button" type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="?url=inscription">Créer un compte</a></p>

<script src="js/mot-de-passe.js"></script>
