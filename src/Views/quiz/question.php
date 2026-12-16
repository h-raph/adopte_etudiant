<?php

use function App\Helpers\asset;
use function App\Helpers\e;
?>
<section class="quiz">
    <p class="quiz__intro">Nous allons trouver pour vous les profils qui vous conviendront le plus.</p>

    <div class="quiz__progression">
        <ol class="quiz__etapes" aria-label="Question <?= $numero ?> sur <?= count($etapes) ?>" data-etapes>
            <?php foreach ($etapes as $etape): ?>
                <li class="quiz__etape quiz__etape--<?= $etape ?>"<?= $etape === 'courante' ? ' aria-current="step"' : '' ?>></li>
            <?php endforeach; ?>
        </ol>
    </div>

    <form class="quiz__form" action="?url=quiz-repondre" method="post">
        <p class="quiz__theme"><?= e($theme) ?></p>
        <h1 class="quiz__question"><?= e(str_replace(" ?", "\u{00A0}?", $question)) ?></h1>

        <div class="quiz__reponses">
            <?php foreach (['oui' => 'Oui', 'non' => 'Non', 'jsp' => 'Passer'] as $valeur => $libelle): ?>
                <button class="quiz__reponse" type="submit" name="reponse" value="<?= $valeur ?>"><?= $libelle ?></button>
            <?php endforeach; ?>
        </div>
    </form>
</section>

<script src="<?= asset('assets/js/progression.js') ?>"></script>
