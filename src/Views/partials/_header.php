<?php use function App\Helpers\asset;
use function App\Helpers\e;
use function App\Helpers\estAdmin;
use function App\Helpers\pastilleDemandes;
use function App\Helpers\photoConnecte;
use function App\Helpers\utilisateurConnecte; ?>
<?php $connecte = utilisateurConnecte(); ?>
<?php $page = $_GET['url'] ?? 'accueil'; ?>
<header class="header">
    <div class="header-inner">
        <a class="logo" href="?url=accueil"><img src="<?= asset('assets/img/logo.svg') ?>" alt="Pépite" width="153" height="30"></a>

        <nav class="header-onglets" aria-label="Navigation principale">
            <?php $onglets = ['accueil' => 'Accueil', 'etudiants' => 'Profils', 'quiz' => 'Divinator'] + ['messages' => 'Messages'] + (estAdmin() ? ['admin' => 'Demandes'] : []); ?>
            <?php foreach ($onglets as $lien => $libelle): ?>
                <?php $actif = $page === $lien || ($lien === 'quiz' && str_starts_with($page, 'quiz')); ?>
                <a class="header-onglets__lien<?= $actif ? ' is-actif' : '' ?>" href="?url=<?= $lien ?>"<?= $actif ? ' aria-current="page"' : '' ?>><?= $libelle ?><?= $lien === 'admin' ? pastilleDemandes() : '' ?></a>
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
                        <span class="badge"><?= ['entreprise' => 'Entreprise', 'admin' => 'Admin'][$connecte['role']] ?? 'Étudiant' ?></span>
                    </li>
                    <?php if (!estAdmin()): ?>
                    <li><a class="nav-lien" href="?url=mon-profil"<?= $page === 'mon-profil' ? ' aria-current="page"' : '' ?>><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21a8 8 0 0 1 16 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>Mon profil</a></li>
                    <?php endif; ?>
                    <?php if ($connecte['role'] === 'entreprise'): ?>
                        <li><a class="nav-lien" href="?url=verification"<?= $page === 'verification' ? ' aria-current="page"' : '' ?>><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8.5 12l2.5 2.5 4.5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Demander la vérification</a></li>
                    <?php endif; ?>
                    <?php if (estAdmin()): ?>
                        <li><a class="nav-lien" href="?url=admin"<?= $page === 'admin' ? ' aria-current="page"' : '' ?>><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8.5 12l2.5 2.5 4.5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Demandes<?= pastilleDemandes() ?></a></li>
                    <?php endif; ?>
                    <li>
                    <button class="nav-lien nav-theme" type="button" data-theme-bouton>
                        <svg class="nav-theme__icone nav-theme__icone--soleil" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <svg class="nav-theme__icone nav-theme__icone--lune" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        <span class="nav-theme__texte" data-theme-texte><?= ($_COOKIE['theme'] ?? '') === 'clair' ? 'PÉPITE theme' : 'Classic theme' ?></span>
                    </button>
                </li>
                    <li>
                        <form action="?url=deconnexion" method="post">
                            <button class="nav-lien nav-lien-accent" type="submit"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Se déconnecter</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li>
                    <button class="nav-lien nav-theme" type="button" data-theme-bouton>
                        <svg class="nav-theme__icone nav-theme__icone--soleil" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <svg class="nav-theme__icone nav-theme__icone--lune" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        <span class="nav-theme__texte" data-theme-texte><?= ($_COOKIE['theme'] ?? '') === 'clair' ? 'PÉPITE theme' : 'Classic theme' ?></span>
                    </button>
                </li>
                    <li><a class="nav-lien" href="?url=connexion">Connexion</a></li>
                    <li><a class="nav-lien nav-lien-accent" href="?url=inscription">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
