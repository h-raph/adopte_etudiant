<?php
/** Page entreprise : publique (?url=entreprise&id=…) ou « Mon profil » ($estMoi), avec le bouton de modification. */

use function App\Helpers\asset;
use function App\Helpers\e;

$site = $entreprise->getSiteinternet();
$linkedin = $entreprise->getLinkedin();
$carte = 'https://www.google.com/maps?' . http_build_query(['q' => $entreprise->getAdresse(), 'hl' => 'fr', 'output' => 'embed']);
?>
<?php if (($compteAdmin ?? null) !== null): ?>
    <?php require __DIR__ . '/../admin/_barre.php'; ?>
<?php elseif ($masque ?? false): ?>
    <p class="message message-error admin-masque">Votre compte a été masqué par un administrateur : les autres utilisateurs ne peuvent plus le voir.</p>
<?php endif; ?>
<article class="fiche fiche--entreprise">
    <div class="fiche__banniere"></div>

    <header class="fiche__entete">
        <div class="fiche__avatar-zone">
            <div class="fiche__avatar">
                <?php if ($entreprise->getPhoto() !== null && is_file(__DIR__ . '/../../../public/assets/img/entreprises/' . $entreprise->getPhoto())): ?>
                    <img class="profil__photo" src="assets/img/entreprises/<?= e($entreprise->getPhoto()) ?>" alt="">
                <?php else: ?>
                    <div class="profil__photo profil__photo--vide" aria-hidden="true">
                        <?= e(mb_strtoupper(mb_substr($user->getPseudo(), 0, 2))) ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($estMoi): ?>
                <button class="fiche__changer fiche__changer--photo" type="button" data-changer-image="photo" aria-label="Modifier la photo de profil" title="Modifier la photo de profil"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></button>
            <?php endif; ?>
        </div>
        <div class="fiche__identite">
            <h1 class="fiche__nom">
                <?php if ($entreprise->isCertifie()) {
                    require __DIR__ . '/../messages/_verifie.php';
                } ?>
                <?= e($user->getPseudo()) ?>
            </h1>
            <p class="fiche__formation"><?= $entreprise->isCertifie() ? 'Entreprise vérifiée' : 'Entreprise' ?></p>
        </div>
    </header>

    <div class="fiche__corps">
        <section class="fiche__section fiche__section--infos" data-bloc>
            <div class="fiche__titre fiche__titre--rose">
                <h2>Informations</h2>
            </div>

            <div class="fiche__infos-zone" data-affichage>
                <ul class="fiche__infos">
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><circle cx="12" cy="9.5" r="2.5" fill="none" stroke="currentColor" stroke-width="2.2"/></svg>
                        <span><?= e($entreprise->getAdresse()) ?></span>
                    </li>
                    <?php // E-mail du contact : visible par l'entreprise seulement, les étudiants passent par la messagerie ?>
                    <?php if ($estMoi): ?>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M3.5 6.5l8.5 7 8.5-7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg>
                            <span><?= e($user->getEmail()) ?></span>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if ($site !== null || $linkedin !== null): ?>
                    <div class="fiche__boutons">
                        <?php if ($site !== null): ?>
                            <a class="fiche__externe" href="<?= e($site) ?>" target="_blank" rel="noopener nofollow">Site internet <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                        <?php endif; ?>
                        <?php if ($linkedin !== null): ?>
                            <a class="fiche__externe" href="<?= e($linkedin) ?>" target="_blank" rel="noopener nofollow">LinkedIn <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($estMoi): ?>
                    <button class="fiche__action" type="button" data-ouvrir="form-infos" aria-label="Modifier mes informations"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier</button>
                <?php endif; ?>
            </div>

            <?php if ($estMoi) {
                require __DIR__ . '/_form-entreprise.php';
            } ?>
        </section>

        <section class="fiche__section fiche__section--carte">
            <div class="fiche__titre">
                <h2>Localisation</h2>
            </div>
            <iframe class="fiche__carte" src="<?= e($carte) ?>" title="Carte : <?= e($entreprise->getAdresse()) ?>" loading="lazy" allowfullscreen></iframe>
        </section>
    </div>
</article>

<?php if ($estMoi): ?>
    <?php require __DIR__ . '/../partials/_recadrage.php'; ?>
    <script src="<?= asset('assets/js/recadrage.js') ?>"></script>
    <script src="<?= asset('assets/js/profil.js') ?>"></script>
<?php endif; ?>
