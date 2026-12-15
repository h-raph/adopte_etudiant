<?php use function App\Helpers\e;
use function App\Helpers\utilisateurConnecte; ?>
<?php $connecte = utilisateurConnecte(); ?>
<header class="header">
    <div class="header-inner">
        <a class="logo" href="?url=accueil">PÉPITE</a>

        <!-- Bouton burger : ouvre / ferme le menu (géré par assets/js/menu.js) -->
        <button class="burger" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Ouvrir le menu">
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
        </button>
    </div>

    <nav class="nav" id="menu-principal" aria-label="Menu principal">
        <ul class="nav-liste">
            <?php if ($connecte): ?>
                <li class="nav-user">
                    <?= e($connecte['pseudo']) ?>
                    <span class="badge"><?= $connecte['role'] === 'entreprise' ? 'Entreprise' : 'Étudiant' ?></span>
                </li>
                <li>
                    <form action="?url=deconnexion" method="post">
                        <button class="nav-lien nav-lien-accent" type="submit">Se déconnecter</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a class="nav-lien" href="?url=connexion">Connexion</a></li>
                <li><a class="nav-lien nav-lien-accent" href="?url=inscription">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
