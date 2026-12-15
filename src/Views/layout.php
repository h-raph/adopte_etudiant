<?php use function App\Helpers\e;
use function App\Helpers\flash; ?>
<!DOCTYPE html>
<html lang="fr">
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
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/menu.js" defer></script>
</head>
<body>
    <?php require __DIR__ . '/partials/_header.php'; ?>

    <main class="container main">
        <?php if ($message = flash()): ?>
            <p class="message message-success"><?= e($message) ?></p>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <?php require __DIR__ . '/partials/_footer.php'; ?>
</body>
</html>
