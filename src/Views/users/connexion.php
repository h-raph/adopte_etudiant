<?php use function App\Helpers\asset;
use function App\Helpers\e; ?>
<section class="page-form page-form--noir">
<div class="page-form__panneau">
    <h2 class="title">Connexion</h2>
    <p class="page-form__texte">Retrouvez votre profil et vos messages.</p>
</div>

<div class="page-form__contenu">

<?php if (isset($erreur)): ?>
    <p class="message message-error"><?= e($erreur) ?></p>
<?php endif; ?>

<form class="form" action="?url=connexion-verif" method="post">
    <div class="form-field">
        <label for="identifiant">Email ou pseudo</label>
        <input type="text" name="identifiant" id="identifiant" value="<?= e($identifiant ?? '') ?>" autocomplete="username" required>
    </div>

    <div class="form-field">
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" autocomplete="current-password" required>
    </div>

    <div class="form-check">
        <input type="checkbox" id="afficher-mdp">
        <label for="afficher-mdp">Afficher le mot de passe</label>
    </div>

    <button class="button button--primary" type="submit">Se connecter</button>
</form>

<p class="form-lien">Pas encore de compte ? <a href="?url=inscription">Créer un compte</a></p>
</div>
</section>

<script src="<?= asset('assets/js/mot-de-passe.js') ?>"></script>
