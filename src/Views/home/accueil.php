<?php
/**
 * @var \App\Models\Student[] $students  quelques étudiants au hasard
 * @var ?string $role  type de compte, ou null si personne n'est connecté
 */

use App\Models\User;

use function App\Helpers\asset;
use function App\Helpers\e;
?>
<div class="accueil">
    <div class="ouverture">
        <section class="hero">
            <h1 class="hero__title">Trouvez votre nouvelle pépite&nbsp;!</h1>

            <div class="hero__texte">
                <p>Des étudiants opérationnels en Créa, Dev et Marketing, prêts à rejoindre votre équipe.</p>

                <div class="actions">
                    <a class="button button--find" href="?url=quiz">Trouver ma pépite</a>
                    <a class="button button--explore" href="?url=etudiants">Explorer les profils</a>
                </div>
            </div>
        </section>

        <div class="banniere">
            <img class="banniere__image" src="<?= asset('assets/img/accueil.jpg') ?>" alt="" width="2400" height="1600">
        </div>

    </div>

    <section class="steps">
        <h2 class="steps__title">Recrutez en 3 étapes</h2>

        <ol class="steps__liste">
            <li class="step step--un">
                <span class="step__numero" aria-hidden="true">01</span>
                <div>
                    <h3 class="step__titre">Jugez sur pièce</h3>
                    <p>Découvrez d'abord les projets concrets des étudiants avant leur CV.</p>
                </div>
            </li>

            <li class="step step--deux">
                <span class="step__numero" aria-hidden="true">02</span>
                <div>
                    <h3 class="step__titre">Swipez ou filtrez</h3>
                    <p>Parcourez librement nos étudiants ou laissez-vous guider par notre Divinator en quelques secondes.</p>
                </div>
            </li>

            <li class="step step--trois">
                <span class="step__numero" aria-hidden="true">03</span>
                <div>
                    <h3 class="step__titre">Rencontrez</h3>
                    <p>Sélectionnez vos coups de cœur et fixez un rendez-vous avec l'école en un clic.</p>
                </div>
            </li>
        </ol>
    </section>

    <?php if ($students !== []): ?>
        <section class="pepites">
            <div class="pepites__entete">
                <h2 class="pepites__title">Des pépites à découvrir</h2>
                <a class="pepites__tout" href="?url=etudiants&vue=grille">Voir tous les profils</a>
            </div>

            <ul class="pepites__liste">
                <?php foreach ($students as $student): ?>
                    <li>
                        <a class="pepite" href="?url=profil&id=<?= $student->getId() ?>">
                            <span class="pepite__visuel"><?php require __DIR__ . '/../students/_photo.php'; ?></span>
                            <strong class="pepite__nom"><?= e($student->getPseudo()) ?></strong>
                            <span class="pepite__formation"><?= e($student->getFormation()) ?> -&nbsp;<?= e($student->getNiveauLabel()) ?></span>
                            <span class="pepite__recherche">Recherche : <?= e($student->getRecherche()) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <section class="appel">
        <div class="appel__contenu">
            <?php if ($role === User::ROLE_ENTREPRISE): ?>
                <h2 class="appel__title">Un profil vous plaît&nbsp;? Écrivez-lui.</h2>
                <p>Ajoutez vos coups de cœur en favoris et démarrez la conversation.</p>
                <div class="actions">
                    <a class="button button--find" href="?url=etudiants">Explorer les profils</a>
                    <a class="button button--clair" href="?url=messages">Mes messages</a>
                </div>
            <?php elseif ($role === User::ROLE_ETUDIANT): ?>
                <h2 class="appel__title">Faites briller votre profil.</h2>
                <p>Projets, expériences, compétences&nbsp;: montrez aux entreprises ce que vous savez faire.</p>
                <div class="actions">
                    <a class="button button--find" href="?url=mon-profil">Compléter mon profil</a>
                    <a class="button button--clair" href="?url=messages">Mes messages</a>
                </div>
            <?php else: ?>
                <h2 class="appel__title">Étudiant ou entreprise, rejoignez Pépite.</h2>
                <p>Montrez vos projets ou trouvez le talent qu'il vous faut.</p>
                <div class="actions">
                    <a class="button button--find" href="?url=inscription">Créer mon compte</a>
                    <a class="button button--clair" href="?url=connexion">Se connecter</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
