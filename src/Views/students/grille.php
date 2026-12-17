<?php

use function App\Helpers\asset;
use function App\Helpers\e;

$vue = 'grille';
$optionsGalerie = array_filter(['favoris' => $seulementFavoris ? 1 : null, 'tous' => $tous ? 1 : null]) + $filtres;
$retourGalerie = '?url=etudiants&vue=grille&' . http_build_query($optionsGalerie);
?>
<section class="profils">
    <?php require __DIR__ . '/_outils.php'; ?>

    <?php if ($students === []): ?>
        <p class="profils__vide"><?= $seulementFavoris ? "Vous n'avez encore aucun favori. Ajoutez-en avec le cœur dans la vue swipe." : 'Aucun profil ne correspond à ces filtres.' ?></p>
    <?php else: ?>
        <div class="grille">
            <?php foreach ($students as $student): ?>
                <?php $estDislike = in_array($student->getId(), $dislikes, true); ?>
                <div class="grille__case<?= $estDislike ? ' is-dislike' : '' ?>">
                <div class="profil profil--mini">
                    <a class="profil__visuel" href="?url=profil&id=<?= $student->getId() ?>&retour=<?= e(urlencode($retourGalerie)) ?>" aria-label="Voir le profil de <?= e($student->getPseudo()) ?>">
                        <?php require __DIR__ . '/_photo.php'; ?>

                        <?php if (in_array($student->getId(), $favoris, true)): ?>
                            <span class="profil__badge-favori" aria-label="Favori">
                                <svg width="11" height="10" viewBox="0 0 24 22" aria-hidden="true"><path d="M12 20.5S2 14.5 2 7.5A5 5 0 0 1 12 5a5 5 0 0 1 10 2.5c0 7-10 13-10 13z" fill="currentColor"/></svg>
                            </span>
                        <?php endif; ?>
                    </a>

                        <?php if ($estAdmin ?? false): ?>
                            <?php require __DIR__ . '/../admin/_menu-carte.php'; ?>
                        <?php endif; ?>
                    <?php if ($student->isMasque()): ?>
                        <span class="admin-statut admin-statut--refusee admin-statut--carte">Masqué</span>
                    <?php endif; ?>

                    <div class="profil__infos">
                        <h2 class="profil__nom">
                            <a class="profil__lien" href="?url=profil&id=<?= $student->getId() ?>&retour=<?= e(urlencode($retourGalerie)) ?>">
                                <span class="profil__avatar" aria-hidden="true"></span>
                                <?= e($student->getPseudo()) ?>
                            </a>
                        </h2>
                        <p class="profil__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>
                        <?php // Mobile : ouvre le profil, où se trouve le bouton de messagerie ?>
                        <a class="profil__contacter" href="?url=profil&id=<?= $student->getId() ?>" aria-label="Contacter <?= e($student->getPseudo()) ?>">Contacter</a>
                    </div>
                </div>

                <?php if ($connecte && !$estDislike): ?>
                    <form class="grille__dislike" action="?url=swipe" method="post">
                        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                        <input type="hidden" name="choix" value="non">
                        <input type="hidden" name="vue" value="grille">
                        <input type="hidden" name="retour" value="<?= e(http_build_query($optionsGalerie)) ?>">
                        <button type="submit" aria-label="Ne plus voir le profil de <?= e($student->getPseudo()) ?>" title="Ne plus voir ce profil">
                            <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M1 1l10 10M11 1L1 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($estDislike): ?>
                    <form class="grille__retirer" action="?url=dislike-retirer" method="post">
                        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                        <input type="hidden" name="retour" value="<?= e(http_build_query(array_filter(['favoris' => $seulementFavoris ? 1 : null, 'tous' => 1]) + $filtres)) ?>">
                        <button type="submit" title="Ne plus masquer ce profil">
                            <svg width="10" height="10" viewBox="0 0 12 12" aria-hidden="true"><path d="M1 1l10 10M11 1L1 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            Passé · Annuler
                        </button>
                    </form>
                <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<script src="<?= asset('assets/js/filtres.js') ?>"></script>
<script src="<?= asset('assets/js/galerie.js') ?>"></script>
