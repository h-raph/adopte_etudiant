<?php
use function App\Helpers\asset;
use function App\Helpers\e;

$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
?>
<section class="etapes <?= $estEntreprise ? 'etapes--bleu' : 'etapes--turquoise' ?>">
    <div class="etapes__panneau">
        <span class="etapes__numero" aria-hidden="true">02</span>
        <h2 class="etapes__titre">Créer un compte <?= $estEntreprise ? 'entreprise' : 'étudiant' ?></h2>
        <p class="etapes__texte"><?= $estEntreprise ? 'Présentez votre entreprise et choisissez votre mot de passe.' : 'Parlez de vous et choisissez votre mot de passe.' ?></p>
    </div>

    <div class="etapes__contenu">
        <?php if (!empty($erreurs)): ?>
            <ul class="message message-error">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="form" action="?url=inscription-store" method="post">
            <?php if ($estEntreprise): ?>
                <h3 class="etapes__sous-titre">Mon entreprise</h3>

                <div class="form-field">
                    <label for="adresse">Adresse</label>
                    <input type="text" name="adresse" id="adresse" maxlength="255" value="<?= $val('adresse') ?>" autocomplete="street-address" required>
                </div>

                <div class="form-field">
                    <label for="siret">SIRET (14 chiffres)</label>
                    <input type="text" name="siret" id="siret" inputmode="numeric" pattern="[0-9 ]{14,17}" value="<?= $val('siret') ?>" required>
                </div>
            <?php else: ?>
                <h3 class="etapes__sous-titre">Mon profil étudiant</h3>

                <?php require __DIR__ . '/_champs-etudiant.php'; ?>

                <div class="form-field">
                    <label for="description">Présentation</label>
                    <textarea name="description" id="description" rows="4" placeholder="Quelques lignes sur vous, vos projets, ce que vous aimez faire…" required><?= $val('description') ?></textarea>
                </div>
            <?php endif; ?>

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
