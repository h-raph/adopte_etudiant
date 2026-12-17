<?php

use function App\Helpers\asset;
use function App\Helpers\e;

$iconePortfolio = '<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';
?>
<section class="quiz quiz--resultats">
    <h1 class="quiz__question">Vos profils idéaux</h1>

    <?php if ($profils === []): ?>
        <p class="quiz__vide">Aucun profil ne correspond pour le moment.</p>
    <?php else: ?>
        <div class="podium" data-podium>
            <?php foreach ($profils as $profil): ?>
                <?php $student = $profil['student']; ?>
                <article class="profil profil--podium" data-carte-podium>
                    <?php if ($student->getPortfolio()): ?>
                        <a class="profil__visuel" href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener" aria-label="Portfolio de <?= e($student->getPseudo()) ?>">
                            <?php require __DIR__ . '/../students/_photo.php'; ?>
                        </a>
                    <?php else: ?>
                        <div class="profil__visuel">
                            <?php require __DIR__ . '/../students/_photo.php'; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($criteres > 0): ?>
                        <span class="profil__score<?= $profil['ecarts'] === 0 ? ' is-parfait' : '' ?>" tabindex="0">
                            <?= $profil['accords'] ?>/<?= $criteres ?>
                            <span class="profil__manques">
                                <?php if ($profil['manques'] === []): ?>
                                    <span class="profil__manque profil__manque--ok">Correspond à tout</span>
                                <?php else: ?>
                                    <?php foreach ($profil['manques'] as $manque): ?>
                                        <span class="profil__manque">− <?= e($manque) ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </span>
                        </span>
                    <?php endif; ?>

                    <div class="profil__infos">
                        <h2 class="profil__nom">
                            <span class="profil__avatar" aria-hidden="true"></span>
                            <?= e($student->getPseudo()) ?>
                        </h2>
                        <p class="profil__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>

                        <div class="profil__details">
                            <div class="profil__details-contenu">
                                <p class="profil__recherche">En recherche <?= e($student->getRechercheLabel()) ?></p>
                                <p class="profil__description"><?= e($student->getDescription()) ?></p>

                                <?php if ($profil['competences'] !== []): ?>
                                    <ul class="profil__competences">
                                        <?php foreach ($profil['competences'] as $competence): ?>
                                            <li><?= e($competence) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <div class="profil__boutons">
                                    <?php if ($student->getPortfolio()): ?>
                                        <a class="profil__portfolio" href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener" aria-label="Portfolio de <?= e($student->getPseudo()) ?>"><?= $iconePortfolio ?></a>
                                    <?php else: ?>
                                        <span class="profil__portfolio" aria-disabled="true" aria-label="Pas de portfolio"><?= $iconePortfolio ?></span>
                                    <?php endif; ?>
                                    <a class="profil__contacter" href="?url=profil&id=<?= $student->getId() ?>">Voir le profil</a>
                                </div>
                            </div>
                        </div>

                        <button class="profil__plus" type="button" aria-expanded="false" data-plus>Voir la description</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="?url=quiz-recommencer" method="post">
        <button class="quiz__suivant" type="submit">Recommencer le questionnaire</button>
    </form>
</section>

<script src="<?= asset('assets/js/quiz.js') ?>"></script>
