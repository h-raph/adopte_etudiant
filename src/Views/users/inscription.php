<?php
use function App\Helpers\asset;
use function App\Helpers\e;
/**
 * @var array $saisie   valeurs déjà saisies (vide au premier affichage)
 * @var array $erreurs
 * @var array $niveaux, $capacites, $recherches
 */
$estEntreprise = ($saisie['role'] ?? '') === 'entreprise';

// Petit raccourci pour garder la valeur saisie dans un champ
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
?>
<section class="page-form">
<h2 class="title">Créer un compte</h2>

<?php if (!empty($erreurs)): ?>
    <ul class="message message-error">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="form form-large" action="?url=inscription-store" method="post">

    <fieldset class="form-roles">
        <legend>Je suis…</legend>
        <label class="form-role">
            <input type="radio" name="role" value="etudiant" <?= $estEntreprise ? '' : 'checked' ?>>
            <span>Étudiant</span>
        </label>
        <label class="form-role">
            <input type="radio" name="role" value="entreprise" <?= $estEntreprise ? 'checked' : '' ?>>
            <span>Entreprise</span>
        </label>
    </fieldset>

    <!-- Champs communs (table user) -->
    <?php require __DIR__ . '/_champs-compte.php'; ?>

    <!-- Profil étudiant (table students) -->
    <fieldset class="form-group <?= $estEntreprise ? 'is-hidden' : '' ?>" data-role="etudiant" <?= $estEntreprise ? 'disabled' : '' ?>>
        <legend>Mon profil étudiant</legend>

        <?php require __DIR__ . '/_champs-etudiant.php'; ?>

        <div class="form-field">
            <label for="description">Présentation</label>
            <textarea name="description" id="description" rows="4" placeholder="Quelques lignes sur vous, vos projets, ce que vous aimez faire…" required><?= $val('description') ?></textarea>
        </div>
    </fieldset>

    <!-- Profil entreprise (table entreprise) -->
    <fieldset class="form-group <?= $estEntreprise ? '' : 'is-hidden' ?>" data-role="entreprise" <?= $estEntreprise ? '' : 'disabled' ?>>
        <legend>Mon entreprise</legend>

        <div class="form-field">
            <label for="adresse">Adresse</label>
            <input type="text" name="adresse" id="adresse" maxlength="255" value="<?= $val('adresse') ?>" autocomplete="street-address" required>
        </div>

        <div class="form-field">
            <label for="siret">SIRET (14 chiffres)</label>
            <input type="text" name="siret" id="siret" inputmode="numeric" pattern="[0-9 ]{14,17}" value="<?= $val('siret') ?>" required>
        </div>
    </fieldset>

    <!-- Mot de passe -->
    <div class="form-row">
        <div class="form-field">
            <label for="password">Mot de passe (8 caractères min.)</label>
            <input type="password" name="password" id="password" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="form-field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" minlength="8" autocomplete="new-password" required>
        </div>
    </div>

    <div class="form-check">
        <input type="checkbox" id="afficher-mdp">
        <label for="afficher-mdp">Afficher le mot de passe</label>
    </div>

    <button class="button button--primary" type="submit">Créer mon compte</button>
</form>

<p class="form-lien">Déjà un compte ? <a href="?url=connexion">Se connecter</a></p>
</section>

<script src="<?= asset('assets/js/mot-de-passe.js') ?>"></script>
<script src="<?= asset('assets/js/inscription.js') ?>"></script>
