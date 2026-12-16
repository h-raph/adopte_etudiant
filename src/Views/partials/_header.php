<?php use function App\Helpers\asset;
use function App\Helpers\e;
use function App\Helpers\photoConnecte;
use function App\Helpers\utilisateurConnecte; ?>
<?php $connecte = utilisateurConnecte(); ?>
<?php $page = $_GET['url'] ?? 'accueil'; ?>
<header class="header">
    <div class="header-inner">
        <a class="logo" href="?url=accueil"><img src="<?= asset('assets/img/logo.svg') ?>" alt="Pépite" width="153" height="30"></a>

        <nav class="header-onglets" aria-label="Navigation principale">
            <?php foreach (['accueil' => 'Accueil', 'etudiants' => 'Profils', 'quiz' => 'Divinator', 'messages' => 'Messages'] as $lien => $libelle): ?>
                <?php $actif = $page === $lien || ($lien === 'quiz' && str_starts_with($page, 'quiz')); ?>
                <a class="header-onglets__lien<?= $actif ? ' is-actif' : '' ?>" href="?url=<?= $lien ?>"<?= $actif ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- Mobile : burger. PC : bouton du compte si connecté, rien sinon (géré par assets/js/menu.js) -->
        <button class="burger<?= $connecte ? ' burger--compte' : '' ?>" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Ouvrir le menu">
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
            <span class="burger-barre"></span>
            <?php if ($connecte): ?>
                <span class="burger-compte">
                    <?php
                    $avatar = ['classe' => 'burger-avatar', 'photo' => photoConnecte(), 'initiales' => mb_strtoupper(mb_substr($connecte['pseudo'], 0, 2))];
                    require __DIR__ . '/_avatar.php';
                    ?>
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
                    <button class="nav-lien nav-theme" type="button" data-theme-bouton>
                        <svg class="nav-theme__icone nav-theme__icone--soleil" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <svg class="nav-theme__icone nav-theme__icone--lune" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        <span class="nav-theme__texte" data-theme-texte><?= ($_COOKIE['theme'] ?? '') === 'clair' ? 'Thème sombre' : 'Thème clair' ?></span>
                    </button>
                </li>
                    <li>
                        <form action="?url=deconnexion" method="post">
                            <button class="nav-lien nav-lien-accent" type="submit">Se déconnecter</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li>
                    <button class="nav-lien nav-theme" type="button" data-theme-bouton>
                        <svg class="nav-theme__icone nav-theme__icone--soleil" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <svg class="nav-theme__icone nav-theme__icone--lune" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        <span class="nav-theme__texte" data-theme-texte><?= ($_COOKIE['theme'] ?? '') === 'clair' ? 'Thème sombre' : 'Thème clair' ?></span>
                    </button>
                </li>
                    <li><a class="nav-lien" href="?url=connexion">Connexion</a></li>
                    <li><a class="nav-lien nav-lien-accent" href="?url=inscription">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
