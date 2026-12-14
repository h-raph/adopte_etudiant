<?php use function App\Helpers\utilisateurConnecte; ?>
<?php $connecte = utilisateurConnecte(); ?>
<header class="header">
    <div class="container header__inner">
        <a class="header__logo" href="?url=accueil">Adopte un étudiant</a>

        <nav class="header__nav">
            <?php if ($connecte): ?>
                <span class="header__user">
                    <?= e($connecte['pseudo']) ?>
                    <span class="badge"><?= $connecte['role'] === 'entreprise' ? 'Entreprise' : 'Étudiant' ?></span>
                </span>
                <form action="?url=deconnexion" method="post">
                    <button class="button button--small" type="submit">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="?url=connexion">Connexion</a>
                <a class="button button--small" href="?url=inscription">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
