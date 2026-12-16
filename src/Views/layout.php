<?php use function App\Helpers\asset;
use function App\Helpers\e;
use function App\Helpers\flash; ?>
<!DOCTYPE html>
<?php $theme = ($_COOKIE['theme'] ?? '') === 'clair' ? 'clair' : 'sombre'; ?>
<html lang="fr" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($titre ?? 'Accueil') . ' — Adopte un étudiant') ?></title>
    <!-- Police Futura PT via Adobe Fonts : remplacer XXXXXXX par l'identifiant du projet web Adobe -->
    <!-- <link rel="stylesheet" href="https://use.typekit.net/XXXXXXX.css"> -->
    <!-- Police Exile via Google Fonts (titres) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Exile&display=swap">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <script src="<?= asset('assets/js/menu.js') ?>" defer></script>
    <script src="<?= asset('assets/js/toast.js') ?>" defer></script>
    <script src="<?= asset('assets/js/theme.js') ?>" defer></script>
</head>
<body>
    <?php require __DIR__ . '/partials/_header.php'; ?>

    <?php if ($message = flash()): ?>
        <div class="toast" role="status" data-toast>
            <p class="toast__texte"><?= e($message) ?></p>
            <button class="toast__fermer" type="button" aria-label="Fermer le message" data-fermer-toast>
                <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M1 1l10 10M11 1L1 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
    <?php endif; ?>

    <main class="container main">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/partials/_footer.php'; ?>
</body>
</html>
