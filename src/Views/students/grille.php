<?php

use function App\Helpers\e;

$vue = 'grille';
?>
<section class="profils">
    <?php require __DIR__ . '/_outils.php'; ?>

    <?php if ($students === []): ?>
        <p class="profils__vide">Aucun profil ne correspond à ces filtres.</p>
    <?php else: ?>
        <div class="grille">
            <?php foreach ($students as $student): ?>
                <a class="profil profil--mini" href="?url=etudiants&id=<?= $student->getId() ?>&<?= e($requete) ?>">
                    <div class="profil__visuel">
                        <?php require __DIR__ . '/_photo.php'; ?>
                    </div>

                    <div class="profil__infos">
                        <h2 class="profil__nom">
                            <span class="profil__avatar" aria-hidden="true"></span>
                            <?= e(ucfirst($student->getPrenom()) . ' ' . mb_strtoupper($student->getNom())) ?>
                        </h2>
                        <p class="profil__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<script src="assets/js/filtres.js"></script>
