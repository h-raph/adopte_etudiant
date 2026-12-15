<?php use function App\Helpers\e; ?>
<?php // $formulaire : id du formulaire affiché ; les erreurs ne concernent que celui qui est rouvert ?>
<?php if ($ouvert === $formulaire): ?>
    <ul class="message message-error">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
