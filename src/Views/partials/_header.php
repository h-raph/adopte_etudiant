<?php use function App\Helpers\e;
use function App\Helpers\utilisateurConnecte; ?>
<?php $connecte = utilisateurConnecte(); ?>
<?php $page = $_GET['url'] ?? 'accueil'; ?>
<header class="header">
    <div class="header-inner">
        <a class="logo" href="?url=accueil">PÉPITE</a>

        <nav class="header-onglets" aria-label="Navigation principale">
            <?php foreach (['accueil' => 'Accueil', 'etudiants' => 'Profils', 'messages' => 'Messages'] as $lien => $libelle): ?>
                <a class="header-onglets__lien<?= $page === $lien ? ' is-actif' : '' ?>" href="?url=<?= $lien ?>"<?= $page === $lien ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- Mobile : burger. PC : bouton du compte si connecté, rien sinon (géré par assets/js/menu.js) -->
        <button class="burger<?= $connecte ? ' burger--compte' : '' ?>" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Ouvrir le menu">
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
            <?php if ($connecte): ?>
                <span class="burger-compte">
                    <span class="burger-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($connecte['pseudo'], 0, 2))) ?></span>
                    <span class="burger-pseudo"><?= e($connecte['pseudo']) ?></span>
                    <svg class="burger-fleche" width="12" height="8" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            <?php endif; ?>
        </button>

        <nav class="nav <?= $connecte ? 'nav--compte' : 'nav--invite' ?>" id="menu-principal" aria-label="Menu principal">
            <ul class="nav-liste">
                <?php if ($connecte): ?>
                    <li class="nav-user">
                        <?= e($connecte['pseudo']) ?>
                        <span class="badge"><?= $connecte['role'] === 'entreprise' ? 'Entreprise' : 'Étudiant' ?></span>
                    </li>
                    <li><a class="nav-lien" href="?url=mon-profil"<?= $page === 'mon-profil' ? ' aria-current="page"' : '' ?>>Mon profil</a></li>
                    <li class="nav-mobile"><a class="nav-lien" href="?url=messages">Messages</a></li>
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
    </div>
</header>
