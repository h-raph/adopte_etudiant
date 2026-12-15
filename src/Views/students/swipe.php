<?php

use function App\Helpers\e;

$vue = 'swipe';
?>
<section class="profils">
    <?php require __DIR__ . '/_outils.php'; ?>

    <div class="pile" data-pile>
        <div class="pile__vide">
            <p>Plus aucun profil à découvrir avec ces filtres.</p>
            <form action="?url=recommencer" method="post">
                <input type="hidden" name="retour" value="<?= e($requete) ?>">
                <button class="filtres__appliquer" type="submit">Recommencer</button>
            </form>
        </div>

        <?php foreach (array_reverse($students) as $student): ?>
            <article class="profil profil--swipe<?= $student === $students[0] ? ' is-dessus' : '' ?>" data-carte data-id="<?= $student->getId() ?>">
                <div class="profil__visuel">
                    <?php require __DIR__ . '/_photo.php'; ?>

                    <form class="profil__favori" action="?url=swipe" method="post" data-favori>
                        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                        <input type="hidden" name="choix" value="favori">
                        <input type="hidden" name="retour" value="<?= e($requete) ?>">
                        <button class="coeur" type="submit" aria-label="Ajouter <?= e(ucfirst($student->getPrenom())) ?> aux favoris">
                            <svg width="14" height="13" viewBox="0 0 24 22" aria-hidden="true"><path d="M12 20.5S2 14.5 2 7.5A5 5 0 0 1 12 5a5 5 0 0 1 10 2.5c0 7-10 13-10 13z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg>
                        </button>
                    </form>
                </div>

                <div class="profil__infos">
                    <h2 class="profil__nom">
                        <span class="profil__avatar" aria-hidden="true"></span>
                        <?= e(ucfirst($student->getPrenom()) . ' ' . mb_strtoupper($student->getNom())) ?>
                    </h2>
                    <p class="profil__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>

                    <div class="profil__details">
                        <p class="profil__recherche">En recherche d'un<?= $student->getRecherche() === 'Alternance' ? 'e' : '' ?> <?= e(mb_strtolower($student->getRecherche())) ?></p>
                        <p class="profil__description"><?= e($student->getDescription()) ?></p>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($students !== []): ?>
        <form class="choix" action="?url=swipe" method="post" data-choix>
            <input type="hidden" name="student_id" value="<?= $students[0]->getId() ?>">
            <input type="hidden" name="retour" value="<?= e($requete) ?>">

            <button class="choix__bouton choix__bouton--non" type="submit" name="choix" value="non" aria-label="Passer ce profil">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true"><path d="M4 4l18 18M22 4L4 22" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            </button>
            <button class="choix__bouton choix__bouton--oui" type="submit" name="choix" value="suivant" aria-label="Profil suivant">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true"><path d="M3 13h20M14 4l9 9-9 9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
    <?php endif; ?>
</section>

<script src="assets/js/filtres.js"></script>
<script src="assets/js/swipe.js"></script>
