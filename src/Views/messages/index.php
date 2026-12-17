<?php

use App\Models\User;

use function App\Helpers\asset;
use function App\Helpers\e;

$initiales = fn (string $nom): string => mb_strtoupper(implode('', array_map(fn ($mot) => mb_substr($mot, 0, 1), array_slice(explode(' ', trim($nom)), 0, 2))));
$chatAvecRetour = true;
$dossierAutre = $role === User::ROLE_ENTREPRISE ? 'etudiants' : 'entreprises';
$dossierMoi = $role === User::ROLE_ENTREPRISE ? 'entreprises' : 'etudiants';
$avatar = function (?string $photo, string $dossier, string $nom, string $classe) use ($initiales): string {
    if ($photo !== null && $photo !== '' && is_file(__DIR__ . '/../../../public/assets/img/' . $dossier . '/' . $photo)) {
        return '<img class="' . $classe . '" src="' . e(asset('assets/img/' . $dossier . '/' . $photo)) . '" alt="">';
    }
    return '<span class="' . $classe . '" aria-hidden="true">' . e($initiales($nom)) . '</span>';
};
?>
<section class="messagerie<?= $choisie ? ' messagerie--ouverte' : '' ?>">
    <aside class="messagerie__liste">
        <h1 class="messagerie__titre">Messagerie</h1>

        <?php if ($conversations !== []): ?>
            <label class="messagerie__recherche">
                <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="search" placeholder="Rechercher" aria-label="Rechercher une conversation" data-recherche-conversation>
            </label>
        <?php endif; ?>

        <?php if ($conversations === []): ?>
            <p class="messagerie__vide">
                <?= match ($role) {
                    User::ROLE_ENTREPRISE => 'Aucune conversation. Contactez un étudiant depuis sa fiche.',
                    User::ROLE_ADMIN => 'Aucune conversation pour le moment.',
                    default => 'Aucune entreprise ne vous a encore contacté.',
                } ?>
            </p>
        <?php else: ?>
            <ul class="messagerie__conversations">
                <?php foreach ($conversations as $conversation): ?>
                    <li data-nom="<?= e(mb_strtolower($conversation['nom'])) ?>">
                        <a class="conversation<?= $actif !== null && (string) $actif['id'] === (string) $conversation['id'] ? ' is-active' : '' ?><?= isset($conversation['disponible']) && !$conversation['disponible'] ? ' is-indisponible' : '' ?>" href="<?= e($conversation['lien'] ?? '?url=messages&avec=' . (int) $conversation['id']) ?>">
                            <?= $avatar($conversation['photo'] ?? null, $dossierAutre, $conversation['nom'], 'conversation__avatar') ?>
                            <span class="conversation__corps">
                                <span class="conversation__haut">
                                    <strong class="conversation__nom">
                                        <?php if (!empty($conversation['favori'])): ?>
                                            <svg class="conversation__etoile" width="12" height="12" viewBox="0 0 24 24" aria-label="Favori"><path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21.1l1.4-7L2 9.3l7-.8z" fill="currentColor"/></svg>
                                        <?php endif; ?>
                                        <?php if (!empty($conversation['certifie'])) {
                                            require __DIR__ . '/_verifie.php';
                                        } ?>
                                        <?= e($conversation['entreprise'] ?? $conversation['nom']) ?>
                                        <?php if (isset($conversation['etudiant'])): ?>
                                            · <?= e($conversation['etudiant']) ?>
                                        <?php endif; ?>
                                    </strong>
                                    <time class="conversation__date"><?= e($formaterDate($conversation['date_envoi'])) ?></time>
                                </span>
                                <span class="conversation__apercu">
                                    <?php if ($conversation['contenu'] === null): ?>
                                        Nouvelle conversation
                                    <?php else: ?>
                                        <?= isset($conversation['auteur']) ? e($conversation['auteur']) . ' : ' : ($conversation['expediteur'] === $role ? 'Vous : ' : '') ?><?= e($conversation['contenu']) ?>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="messagerie__vide" data-aucun-resultat hidden>Aucune conversation trouvée.</p>
        <?php endif; ?>
    </aside>

    <div class="messagerie__chat">
        <?php if ($actif === null): ?>
            <p class="messagerie__invite">Sélectionnez une conversation pour l'afficher.</p>
        <?php else: ?>
            <?php require __DIR__ . '/_chat.php'; ?>
        <?php endif; ?>
    </div>
</section>

<script src="<?= asset('assets/js/messages.js') ?>"></script>
