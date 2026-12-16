<?php
use function App\Helpers\asset;
?>
<div class="accueil">
    <section class="hero">
        <div class="hero__texte">
            <h1 class="hero__title">Trouvez votre nouvelle pépite&nbsp;!</h1>

            <p>Des étudiants opérationnels en Créa, Dev et Marketing, prêts à rejoindre votre équipe.</p>

            <div class="actions">
                <a class="button button--find" href="?url=etudiants&vue=grille">Trouver ma pépite</a>
                <a class="button button--explore" href="?url=etudiants">Explorer les profils</a>
            </div>
        </div>

        <img class="hero__image" src="<?= asset('assets/img/accueil.jpg') ?>" alt="" width="1200" height="1140">
    </section>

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
                    <p>Parcourez librement nos étudiants ou laissez-vous guider par notre quiz en quelques secondes.</p>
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
</div>
