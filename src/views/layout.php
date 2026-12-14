<?php use function App\Helpers\flash; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($titre ?? 'Accueil') . ' — Adopte un étudiant') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/_header.php'; ?>

    <main class="container">
        <?php if ($message = flash()): ?>
            <p class="flash"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <?php require __DIR__ . '/partials/_footer.php'; ?>
</body>
</html>
