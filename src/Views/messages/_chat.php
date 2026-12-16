<?php

use App\Models\User;

use function App\Helpers\e;

$initiales ??= fn (string $nom): string => mb_strtoupper(implode('', array_map(fn ($mot) => mb_substr($mot, 0, 1), array_slice(explode(' ', trim($nom)), 0, 2))));
?>
<header class="chat__entete">
    <?php if (!empty($chatAvecRetour)): ?>
    <a class="chat__retour" href="?url=messages" aria-label="Retour aux conversations">
        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M12 4l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <?php endif; ?>
    <?php
    $avatar = ['classe' => 'conversation__avatar', 'photo' => $actif['photo'] ?? null, 'initiales' => $initiales($actif['nom'])];
    require __DIR__ . '/../partials/_avatar.php';
    ?>
    <div class="chat__identite">
        <?php if ($role === User::ROLE_ETUDIANT): ?>
            <strong>
                <a href="?url=entreprise&id=<?= (int) $actif['id'] ?>"><?= e($actif['nom']) ?></a>
                <?php if (!empty($actif['certifie'])) {
                    require __DIR__ . '/_verifie.php';
                } ?>
            </strong>
        <?php else: ?>
            <strong><?= e($actif['nom']) ?></strong>
        <?php endif; ?>
        <span><?= e($actif['sous_titre']) ?></span>
    </div>

    <?php if ($role === User::ROLE_ETUDIANT && !empty($moiEtudiant)): ?>
        <button class="chat__partager" type="button" data-ouvrir-partage>
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="11" r="2.2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M5.8 16.5c.6-1.6 1.8-2.4 3.2-2.4s2.6.8 3.2 2.4M14.5 10h4M14.5 13.5h3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Partager mes coordonnées
        </button>

        <dialog class="partage" id="partage">
            <form class="partage__form" action="?url=message-partager" method="post">
                <input type="hidden" name="avec" value="<?= (int) $actif['id'] ?>">

                <h2 class="partage__titre">Partager vos coordonnées ?</h2>
                <p class="partage__texte">Êtes-vous sûr de vouloir envoyer ces informations à <strong><?= e($actif['nom']) ?></strong> ? Elles resteront visibles dans la conversation.</p>

                <dl class="partage__liste">
                    <dt>Nom</dt>
                    <dd><?= e(ucfirst($moiEtudiant->getPrenom()) . ' ' . mb_strtoupper($moiEtudiant->getNom())) ?></dd>
                    <dt>Ville</dt>
                    <dd><?= e($moiEtudiant->getVille()) ?></dd>
                    <dt>E-mail</dt>
                    <dd><?= e($moiEtudiant->getEmail()) ?></dd>
                </dl>

                <label class="partage__label" for="telephone">Téléphone <span>(facultatif)</span></label>
                <input class="partage__champ" type="tel" name="telephone" id="telephone" value="<?= e($moiEtudiant->getTelephone() ?? '') ?>" placeholder="06 12 34 56 78" maxlength="20">

                <div class="partage__actions">
                    <button class="partage__annuler" type="button" data-fermer-partage>Annuler</button>
                    <button class="filtres__appliquer" type="submit">Oui, envoyer</button>
                </div>
            </form>
        </dialog>

        <form class="chat__favori" action="?url=message-favori" method="post">
            <input type="hidden" name="avec" value="<?= (int) $actif['id'] ?>">
            <button class="etoile<?= !empty($actif['favori']) ? ' is-actif' : '' ?>" type="submit" aria-pressed="<?= !empty($actif['favori']) ? 'true' : 'false' ?>" aria-label="<?= !empty($actif['favori']) ? 'Retirer des favoris' : 'Mettre en favori' ?>" title="<?= !empty($actif['favori']) ? 'Retirer des favoris' : 'Mettre en favori' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21.1l1.4-7L2 9.3l7-.8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            </button>
        </form>
    <?php endif; ?>
</header>

<div class="chat__fil" data-fil>
    <?php if ($fil === []): ?>
        <p class="chat__debut">Démarrez la conversation avec <?= e($actif['nom']) ?>.</p>
    <?php endif; ?>

    <?php foreach ($fil as $message): ?>
        <div class="bulle <?= $message->getExpediteur() === $role ? 'bulle--moi' : 'bulle--autre' ?><?= $message->getType() === 'coordonnees' ? ' bulle--carte' : '' ?>">
            <?php if ($message->getType() === 'coordonnees'): ?>
                <p class="bulle__carte-titre">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="11" r="2.2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M14.5 10h4M14.5 13.5h3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Coordonnées partagées
                </p>
            <?php endif; ?>
            <p class="bulle__texte"><?= nl2br(e($message->getContenu())) ?></p>
            <time class="bulle__date"><?= e($formaterDate($message->getDateEnvoi())) ?></time>
        </div>
    <?php endforeach; ?>
</div>

<form class="chat__form" action="?url=message-envoyer" method="post" data-chat-form>
    <input type="hidden" name="avec" value="<?= (int) $actif['id'] ?>">
    <label class="chat__label" for="contenu">Votre message</label>
    <textarea class="chat__champ" name="contenu" id="contenu" rows="1" maxlength="2000" placeholder="Écrire un message…" required></textarea>
    <button class="chat__envoyer" type="submit" aria-label="Envoyer">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12l18-9-7 18-2.5-7.5z" fill="currentColor"/></svg>
    </button>
</form>
