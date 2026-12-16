<?php
/** Page entreprise : publique (?url=entreprise&id=…) ou « Mon profil » ($estMoi), avec le bouton de modification. */

use function App\Helpers\asset;
use function App\Helpers\e;

$site = $entreprise->getSiteinternet();
$linkedin = $entreprise->getLinkedin();
$banniere = $entreprise->getBanniere();
$carte = 'https://www.google.com/maps?' . http_build_query(['q' => $entreprise->getAdresse(), 'hl' => 'fr', 'output' => 'embed']);
?>
<article class="fiche">
    <?php if ($banniere !== null): ?>
        <img class="fiche__banniere fiche__banniere--image" src="<?= e(asset('assets/img/entreprises/' . $banniere)) ?>" alt="Page d'accueil du site de <?= e($user->getPseudo()) ?>">
    <?php else: ?>
        <div class="fiche__banniere"></div>
    <?php endif; ?>

    <header class="fiche__entete">
        <div class="fiche__avatar">
            <div class="profil__photo profil__photo--vide" aria-hidden="true">
                <?= e(mb_strtoupper(mb_substr($user->getPseudo(), 0, 2))) ?>
            </div>
        </div>
        <div class="fiche__identite">
            <h1 class="fiche__nom"><?= e($user->getPseudo()) ?></h1>
            <p class="fiche__formation">Entreprise</p>
            <?php if ($entreprise->isCertifie()): ?>
                <p class="badge badge--verifie">
                    <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Entreprise vérifiée
                </p>
            <?php endif; ?>
        </div>
    </header>

    <section class="fiche__section fiche__section--seule" data-bloc>
        <div class="fiche__titre">
            <h2>Informations</h2>
            <?php if ($estMoi): ?>
                <button class="fiche__action" type="button" data-ouvrir="form-infos" aria-label="Modifier mes informations"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier</button>
            <?php endif; ?>
        </div>

        <ul class="fiche__infos" data-affichage>
            <li>Adresse : <?= e($entreprise->getAdresse()) ?></li>
            <li>SIRET : <?= e($entreprise->getSiret()) ?></li>
            <?php // Nom et e-mail du contact : visibles par l'entreprise seulement, les étudiants passent par la messagerie ?>
            <?php if ($estMoi): ?>
                <li>Contact : <?= e(ucfirst($user->getPrenom()) . ' ' . mb_strtoupper($user->getNom())) ?></li>
                <li>E-mail : <?= e($user->getEmail()) ?></li>
            <?php endif; ?>
            <li>Site internet :
                <?php if ($site !== null): ?>
                    <a href="<?= e($site) ?>" target="_blank" rel="noopener nofollow"><?= e($site) ?></a>
                <?php else: ?>
                    non renseigné
                <?php endif; ?>
            </li>
            <li>LinkedIn :
                <?php if ($linkedin !== null): ?>
                    <a href="<?= e($linkedin) ?>" target="_blank" rel="noopener nofollow"><?= e($linkedin) ?></a>
                <?php else: ?>
                    non renseigné
                <?php endif; ?>
            </li>
        </ul>

        <?php if ($estMoi) {
            require __DIR__ . '/_form-entreprise.php';
        } ?>
    </section>

    <section class="fiche__section fiche__section--seule">
        <div class="fiche__titre">
            <h2>Localisation</h2>
        </div>
        <iframe class="fiche__carte" src="<?= e($carte) ?>" title="Carte : <?= e($entreprise->getAdresse()) ?>" loading="lazy" allowfullscreen></iframe>
    </section>
</article>

<?php if ($estMoi): ?>
    <script src="<?= asset('assets/js/profil.js') ?>"></script>
<?php endif; ?>
