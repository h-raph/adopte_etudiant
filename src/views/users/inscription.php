<h2 class="title">Créer un compte</h2>

<?php if (!empty($erreurs)): ?>
    <ul class="error">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="form" action="?url=inscription-store" method="post">
    <div class="form__field">
        <label for="nom">Nom ou entreprise</label>
        <input type="text" name="nom" id="nom" maxlength="100" value="<?= htmlspecialchars($saisie['nom'] ?? '') ?>" autocomplete="organization" required>
    </div>

    <div class="form__field">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" maxlength="150" value="<?= htmlspecialchars($saisie['email'] ?? '') ?>" autocomplete="email" required>
    </div>

    <div class="form__field">
        <label for="password">Mot de passe (8 caractères minimum)</label>
        <input type="password" name="password" id="password" minlength="8" autocomplete="new-password" required>
    </div>

    <div class="form__field">
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8" autocomplete="new-password" required>
    </div>

    <div class="form__check">
        <input type="checkbox" id="afficher-mdp">
        <label for="afficher-mdp">Afficher le mot de passe</label>
    </div>

    <button class="button" type="submit">Créer mon compte</button>
</form>

<p>Déjà un compte ? <a href="?url=connexion">Se connecter</a></p>

<script src="js/mot-de-passe.js"></script>
