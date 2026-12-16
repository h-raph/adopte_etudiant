<?php

use App\Models\User;

use function App\Helpers\asset;
use function App\Helpers\e;

$initiales = fn (string $nom): string => mb_strtoupper(implode('', array_map(fn ($mot) => mb_substr($mot, 0, 1), array_slice(explode(' ', trim($nom)), 0, 2))));
$chatAvecRetour = true;
?>
<section class="messagerie<?= $choisie ? ' messagerie--ouverte' : '' ?>">
    <aside class="messagerie__liste">
        <h1 class="messagerie__titre">Messages</h1>

        <?php if ($conversations === []): ?>
            <p class="messagerie__vide">
                <?= $role === User::ROLE_ENTREPRISE
                    ? 'Aucune conversation. Contactez un étudiant depuis sa fiche.'
                    : 'Aucune entreprise ne vous a encore contacté.' ?>
            </p>
        <?php else: ?>
            <ul class="messagerie__conversations">
                <?php foreach ($conversations as $conversation): ?>
                    <li>
                        <a class="conversation<?= $actif !== null && (int) $actif['id'] === (int) $conversation['id'] ? ' is-active' : '' ?>" href="?url=messages&avec=<?= (int) $conversation['id'] ?>">
                            <?php
                            $avatar = ['classe' => 'conversation__avatar', 'photo' => $conversation['photo'] ?? null, 'initiales' => $initiales($conversation['nom'])];
                            require __DIR__ . '/../partials/_avatar.php';
                            ?>
                            <span class="conversation__corps">
                                <span class="conversation__haut">
                                    <strong class="conversation__nom">
                                        <?php if (!empty($conversation['favori'])): ?>
                                            <svg class="conversation__etoile" width="12" height="12" viewBox="0 0 24 24" aria-label="Favori"><path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21.1l1.4-7L2 9.3l7-.8z" fill="currentColor"/></svg>
                                        <?php endif; ?>
                                        <?= e($conversation['nom']) ?>
                                        <?php if (!empty($conversation['certifie'])) {
                                            require __DIR__ . '/_verifie.php';
                                        } ?>
                                    </strong>
                                    <time class="conversation__date"><?= e($formaterDate($conversation['date_envoi'])) ?></time>
                                </span>
                                <span class="conversation__apercu">
                                    <?php if ($conversation['contenu'] === null): ?>
                                        Nouvelle conversation
                                    <?php else: ?>
                                        <?= $conversation['expediteur'] === $role ? 'Vous : ' : '' ?><?= e($conversation['contenu']) ?>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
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
