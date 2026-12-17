<?php
use App\Models\User;
use function App\Helpers\e;

$estEntreprise = false;
$aidePseudo = "(ou nom de l'entreprise)";
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
?>
<section class="etapes etapes--rose">
    <div class="etapes__panneau">
        <span class="etapes__numero" aria-hidden="true">01</span>
        <h2 class="etapes__titre">Créer un compte</h2>
        <p class="etapes__texte">Étudiant&nbsp;? Utilisez votre adresse <strong><?= e(User::DOMAINE_ETUDIANT) ?></strong> pour créer votre profil étudiant.</p>
    </div>

    <div class="etapes__contenu">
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
