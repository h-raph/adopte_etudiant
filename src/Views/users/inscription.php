<?php
use App\Models\User;
use function App\Helpers\e;
/**
 * Inscription, page 1 : l'email saisi ici décide du profil demandé à la page 2.
 * @var array $saisie   valeurs déjà saisies (vide au premier affichage)
 * @var array $erreurs
 */
$aidePseudo = "(ou nom de l'entreprise)";

// Petit raccourci pour garder la valeur saisie dans un champ
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
?>
<section class="page-form page-form--rose">
<div class="page-form__panneau">
    <span class="page-form__numero" aria-hidden="true">01</span>
    <h2 class="title">Créer un compte</h2>
    <p class="page-form__texte">Étudiant&nbsp;? Utilisez votre adresse <?= e(User::DOMAINE_ETUDIANT) ?> pour créer votre profil étudiant.</p>
</div>

<div class="page-form__contenu">

<?php if (!empty($erreurs)): ?>
    <ul class="message message-error">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="form" action="?url=inscription-compte" method="post">
    <?php require __DIR__ . '/_champs-compte.php'; ?>

    <button class="button button--primary" type="submit">Continuer</button>
</form>

<p class="form-lien">Déjà un compte ? <a href="?url=connexion">Se connecter</a></p>
</div>
</section>
