<?php
use function App\Helpers\asset;
use function App\Helpers\e;
/**
 * Inscription, page 2 : profil étudiant ou entreprise, et mot de passe.
 * @var array $saisie   infos de la page 1, plus les valeurs déjà saisies ici
 * @var array $erreurs
 * @var bool $estEntreprise
 * @var array $niveaux, $capacites, $recherches
 */

// Petit raccourci pour garder la valeur saisie dans un champ
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
?>
<section class="page-form <?= $estEntreprise ? 'page-form--bleu' : 'page-form--turquoise' ?>">
<div class="page-form__panneau">
    <span class="page-form__numero" aria-hidden="true">02</span>
    <h2 class="title"><?= $estEntreprise ? 'Créer un compte entreprise' : 'Créer un compte étudiant' ?></h2>
    <p class="page-form__texte"><?= $estEntreprise
        ? 'Présentez votre entreprise et choisissez votre mot de passe.'
        : 'Parlez de vous et choisissez votre mot de passe.' ?></p>
</div>

<div class="page-form__contenu">

<?php if (!empty($erreurs)): ?>
    <ul class="message message-error">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="form" action="?url=inscription-store" method="post">

    <?php if ($estEntreprise): ?>
    <!-- Profil entreprise (table entreprise) -->
    <fieldset class="form-group">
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
    <?php else: ?>
    <!-- Profil étudiant (table students) -->
    <fieldset class="form-group">
        <legend>Mon profil étudiant</legend>

        <?php require __DIR__ . '/_champs-etudiant.php'; ?>

        <div class="form-field">
            <label for="description">Présentation</label>
            <textarea name="description" id="description" rows="4" placeholder="Quelques lignes sur vous, vos projets, ce que vous aimez faire…" required><?= $val('description') ?></textarea>
        </div>
    </fieldset>
    <?php endif; ?>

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

<p class="form-lien">Votre email : <?= $val('email') ?>. <a href="?url=inscription">Modifier</a></p>
</div>
</section>

<script src="<?= asset('assets/js/mot-de-passe.js') ?>"></script>
