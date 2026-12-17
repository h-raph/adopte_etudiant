<?php
use function App\Helpers\asset;
use function App\Helpers\estAdmin;
use function App\Helpers\pastilleDemandes;

$page = $_GET['url'] ?? 'accueil';
$accueil = $page === 'accueil';
$compact = in_array($page, ['messages', 'verification', 'connexion', 'inscription', 'connexion-verif', 'inscription-compte', 'inscription-profil', 'inscription-store', 'mon-profil', 'profil-enregistrer', 'profil', 'entreprise'], true) || str_starts_with($page, 'quiz') || ($page === 'etudiants' && ($_GET['vue'] ?? '') !== 'grille');
?>
<footer class="footer<?= $compact ? ' footer--compact' : '' ?><?= $accueil ? ' footer--accueil' : '' ?>">
    <nav class="onglets" aria-label="Navigation rapide">
        <a class="onglets__lien<?= $page === 'accueil' ? ' is-actif' : '' ?>" href="?url=accueil"<?= $page === 'accueil' ? ' aria-current="page"' : '' ?>>
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <span>Accueil</span>
        </a>
        <a class="onglets__lien<?= $page === 'etudiants' ? ' is-actif' : '' ?>" href="?url=etudiants"<?= $page === 'etudiants' ? ' aria-current="page"' : '' ?>>
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M9 17h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <span>Profils</span>
        </a>
        <a class="onglets__lien<?= str_starts_with($page, 'quiz') ? ' is-actif' : '' ?>" href="?url=quiz"<?= str_starts_with($page, 'quiz') ? ' aria-current="page"' : '' ?>>
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="17" r="1.2" fill="currentColor"/></svg>
            <span>Divinator</span>
        </a>
        <a class="onglets__lien<?= $page === 'messages' ? ' is-actif' : '' ?>" href="?url=messages"<?= $page === 'messages' ? ' aria-current="page"' : '' ?>>
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <span>Messages</span>
        </a>
        <?php if (estAdmin()): ?>
            <a class="onglets__lien<?= $page === 'admin' ? ' is-actif' : '' ?>" href="?url=admin"<?= $page === 'admin' ? ' aria-current="page"' : '' ?>>
                <span class="onglets__icone">
                    <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8.5 12l2.5 2.5 4.5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?= pastilleDemandes() ?>
                </span>
                <span>Demandes</span>
            </a>
        <?php endif; ?>
    </nav>

    <?php if ($compact): ?>
    <div class="footer__mini">
        <a class="footer__logo" href="?url=accueil">PÉPITE</a>
        <p>&copy; <?= date('Y') ?> Pépite · Adopte un étudiant · <a href="mailto:contact@pepite.fr">contact@pepite.fr</a></p>
        <div class="footer__reseaux footer__reseaux--mini">
            <a href="#" aria-label="Instagram">
                <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg>
            </a>
            <a href="#" aria-label="LinkedIn">
                <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9h3.5v11H4zM5.75 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.3v1.6c.5-.9 1.7-1.9 3.5-1.9 3.6 0 4.2 2.3 4.2 5.4V20h-3.5v-5.2c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8V20H10z" fill="currentColor"/></svg>
            </a>
            <a href="#" aria-label="TikTok">
                <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h3c.3 2 1.6 3.4 4 3.6v3.1c-1.5 0-2.9-.4-4-1.2v6.8A5.7 5.7 0 1 1 11.3 10v3.2a2.6 2.6 0 1 0 2.7 2.5z" fill="currentColor"/></svg>
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="footer__classique">
        <div class="footer__colonnes">
            <div class="footer__marque">
                <?php if ($accueil): ?>
                    <a class="logo" href="?url=accueil"><img src="<?= asset('assets/img/logo.svg') ?>" alt="Pépite" width="153" height="30"></a>
                <?php else: ?>
                    <a class="footer__logo" href="?url=accueil">PÉPITE</a>
                <?php endif; ?>
                <p>Le talent numérique qui débloque vos projets. Des étudiants en Créa, Dev et Marketing prêts à rejoindre votre équipe.</p>
            </div>

            <div class="footer__colonne">
                <h2 class="footer__titre">Navigation</h2>
                <ul>
                    <li><a href="?url=accueil">Accueil</a></li>
                    <li><a href="?url=etudiants">Swiper les profils</a></li>
                    <li><a href="?url=etudiants&vue=grille">Galerie des profils</a></li>
                    <li><a href="?url=quiz">Divinator</a></li>
                    <li><a href="?url=messages">Messages</a></li>
                </ul>
            </div>

            <div class="footer__colonne">
                <h2 class="footer__titre">Contact</h2>
                <ul>
                    <li><a href="mailto:contact@pepite.fr">contact@pepite.fr</a></li>
                    <li><a href="tel:+33100000000">01 00 00 00 00</a></li>
                    <li>Lyon, France</li>
                </ul>
            </div>

            <div class="footer__colonne">
                <h2 class="footer__titre">Suivez-nous</h2>
                <div class="footer__reseaux">
                    <a href="#" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg>
                    </a>
                    <a href="#" aria-label="LinkedIn">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9h3.5v11H4zM5.75 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.3v1.6c.5-.9 1.7-1.9 3.5-1.9 3.6 0 4.2 2.3 4.2 5.4V20h-3.5v-5.2c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8V20H10z" fill="currentColor"/></svg>
                    </a>
                    <a href="#" aria-label="TikTok">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h3c.3 2 1.6 3.4 4 3.6v3.1c-1.5 0-2.9-.4-4-1.2v6.8A5.7 5.7 0 1 1 11.3 10v3.2a2.6 2.6 0 1 0 2.7 2.5z" fill="currentColor"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer__bas">
            <p>&copy; <?= date('Y') ?> Pépite · Adopte un étudiant</p>
            <p>Mentions légales · Confidentialité</p>
        </div>
    </div>
    <?php endif; ?>
</footer>
