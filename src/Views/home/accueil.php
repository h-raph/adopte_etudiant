<?php

use function App\Helpers\e;
use function App\Helpers\utilisateurConnecte;

$user = utilisateurConnecte();
?>

<section class="hero">
    <h4 class="hero__title">Adopte le talent numérique qui débloque vos projets</h4>

    <p>Des étudiants opérationnels en Créa, Dev et Marketing, prêts à rejoindre votre équipe.</p>

    <div class="actions">
        <a class="button button--find" href="?url=etudiants&vue=grille">Trouver mon profil idéal</a>
        <a class="button button--explore" href="?url=etudiants">Explorer les profils</a>
    </div>
</section>

<section class="steps">
    <h2 class="steps__title">Rectrutez en 3 étapes</h2>

    <div class="step step--un">
        <h2>01</h2>

        <div>
            <span>Jugez sur pièce</span>
            <p>Découvrez d'abord les projets concrets des étudiants avant leur CV.</p>
        </div>
    </div>

    <div class="step step--deux">
        <h2>02</h2>

        <div>
            <span>Swipez ou filtrez</span>
            <p>Parcourez librement nos étudiants ou laissez-vous guider par notre quiz en quelques secondes.</p>
        </div>
    </div>

    <div class="step step--trois">
        <h2>03</h2>

        <div>
            <span>Rencontrez</span>
            <p>Sélectionnez vos coups de cœur et fixez un rendez-vous avec l'école en un clic.</p>
        </div>
    </div>
</section>

<section class="benefits">
    <h2 class="benefits__title">Pourquoi La Manu ?</h2>

        <div class="benefit">
            <img class="benefit__icon" src="assets/img/icons/icone-energie.svg" alt="" width="71" height="71">
            <h3 class="benefit__title">Agilité immédiate</h3>
            <p class="benefit__text">Débloquez vos chantiers web, design ou réseaux sociaux grâce à des profils formés aux derniers outils.</p>
        </div>

        <div class="benefit">
            <img class="benefit__icon" src="assets/img/icons/icone-argent.svg" alt="" width="71" height="71">
            <h3 class="benefit__title">Budget maîtrisé</h3>
            <p class="benefit__text">Gratification légale accessible en stage, aides OPCO en alternance et zéro frais de cabinet.</p>
        </div>

        <div class="benefit">
            <img class="benefit__icon" src="assets/img/icons/icone-profil.svg" alt="" width="71" height="71">
            <h3 class="benefit__title">Futurs collaborateurs</h3>
            <p class="benefit__text">Formez vos talents de demain à votre culture d'entreprise et valorisez vos managers.</p>
        </div>
</section>

<!-- <?php if ($user): ?>
    <p>
        Vous êtes connecté en tant que <strong><?= e($user['pseudo']) ?></strong>
        (<?= e($user['prenom'] . ' ' . $user['nom']) ?>, compte <?= $user['role'] === 'entreprise' ? 'entreprise' : 'étudiant' ?>).
    </p>
<?php else: ?>
    <p>Trouvez le stagiaire, l'alternant ou le futur collaborateur qu'il vous faut.</p>
    <p class="actions">
        <a class="button" href="?url=connexion">Se connecter</a>
        <a class="button button-ghost" href="?url=inscription">Créer un compte</a>
    </p>
<?php endif; ?> -->