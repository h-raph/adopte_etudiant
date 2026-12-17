<?php

use App\Models\User;

use function App\Helpers\e;

$initiales ??= fn (string $nom): string => mb_strtoupper(implode('', array_map(fn ($mot) => mb_substr($mot, 0, 1), array_slice(explode(' ', trim($nom)), 0, 2))));
$lienAutre = match ($role) {
    User::ROLE_ADMIN => '?url=entreprise&id=' . (int) $actif['entreprise_id'],
    User::ROLE_ETUDIANT => '?url=entreprise&id=' . (int) $actif['id'],
    default => '?url=profil&id=' . (int) $actif['id'],
};
$indisponible = isset($actif['disponible']) && !$actif['disponible'];
$lienMoi = $role === User::ROLE_ADMIN ? '?url=profil&id=' . (int) $actif['student_id'] : '?url=mon-profil';
?>
<header class="chat__entete<?= $indisponible ? ' is-indisponible' : '' ?>">
    <?php if (!empty($chatAvecRetour)): ?>
    <a class="chat__retour" href="?url=messages" aria-label="Retour aux conversations">
        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M12 4l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <?php endif; ?>
    <?php if ($indisponible): ?>
        <?= $avatar($actif['photo'] ?? null, $dossierAutre, $actif['nom'], 'chat__avatar') ?>
    <?php else: ?>
        <a class="avatar-lien" href="<?= e($lienAutre) ?>" aria-label="Voir le profil de <?= e($actif['nom']) ?>"><?= $avatar($actif['photo'] ?? null, $dossierAutre, $actif['nom'], 'chat__avatar') ?></a>
    <?php endif; ?>
    <div class="chat__identite">
        <?php if ($role === User::ROLE_ADMIN): ?>
            <strong>
                <?php if (!empty($actif['certifie'])) {
                    require __DIR__ . '/_verifie.php';
                } ?>
                <a href="?url=entreprise&id=<?= (int) $actif['entreprise_id'] ?>"><?= e($actif['entreprise']) ?></a>
            </strong>
            <span>avec <a href="?url=profil&id=<?= (int) $actif['student_id'] ?>"><?= e($actif['etudiant']) ?></a> · lecture seule</span>
        <?php elseif ($role === User::ROLE_ETUDIANT): ?>
            <strong>
                <?php if (!empty($actif['certifie'])) {
                    require __DIR__ . '/_verifie.php';
                } ?>
                <a href="?url=entreprise&id=<?= (int) $actif['id'] ?>"><?= e($actif['nom']) ?></a>
            </strong>
        <?php else: ?>
            <strong><?= e($actif['nom']) ?></strong>
        <?php endif; ?>
        <?php if ($role !== User::ROLE_ADMIN): ?>
            <span><?= $indisponible ? 'Profil indisponible' : e($actif['sous_titre']) ?></span>
        <?php endif; ?>
    </div>

    <?php if ($role === User::ROLE_ETUDIANT && !empty($moiEtudiant)): ?>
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
                    <button class="partage__envoyer" type="submit">Oui, envoyer</button>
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
        <?php $deMoi = $message->getExpediteur() === ($role === User::ROLE_ADMIN ? User::ROLE_ETUDIANT : $role); ?>
        <div class="ligne-bulle <?= $deMoi ? 'ligne-bulle--moi' : 'ligne-bulle--autre' ?>">
        <?php $visuel = $deMoi ? $avatar($maPhoto ?? null, $dossierMoi, $moiNom ?? 'Moi', 'ligne-bulle__avatar') : $avatar($actif['photo'] ?? null, $dossierAutre, $actif['nom'], 'ligne-bulle__avatar'); ?>
        <?php if (!$deMoi && $indisponible): ?>
            <?= $visuel ?>
        <?php else: ?>
            <a class="avatar-lien" href="<?= e($deMoi ? $lienMoi : $lienAutre) ?>" tabindex="-1" aria-hidden="true"><?= $visuel ?></a>
        <?php endif; ?>
        <div class="bulle <?= $deMoi ? 'bulle--moi' : 'bulle--autre' ?><?= $message->getType() === 'coordonnees' ? ' bulle--carte' : '' ?>">
            <?php if ($message->getType() === 'coordonnees'): ?>
                <p class="bulle__carte-titre">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="11" r="2.2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M14.5 10h4M14.5 13.5h3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Coordonnées partagées
                </p>
            <?php endif; ?>
            <p class="bulle__texte"><?= nl2br(e($message->getContenu())) ?></p>
            <time class="bulle__date"><?= e($formaterDate($message->getDateEnvoi())) ?></time>
        </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($role === User::ROLE_ADMIN): ?>
<p class="chat__lecture">Vous consultez cette conversation en tant qu'administrateur : vous ne pouvez pas y répondre.</p>
<?php else: ?>
<form class="chat__form" action="?url=message-envoyer" method="post" data-chat-form>
    <input type="hidden" name="avec" value="<?= (int) $actif['id'] ?>">
    <?php if ($role === User::ROLE_ETUDIANT && !empty($moiEtudiant)): ?>
        <button class="chat__plus" type="button" data-ouvrir-partage aria-label="Partager mes coordonnées" title="Partager mes coordonnées">
            <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        </button>
    <?php endif; ?>
    <label class="chat__label" for="contenu">Votre message</label>
    <textarea class="chat__champ" name="contenu" id="contenu" rows="1" maxlength="2000" placeholder="Message" required></textarea>
    <button class="chat__envoyer" type="submit" aria-label="Envoyer">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12l18-9-7 18-2.5-7.5z" fill="currentColor"/></svg>
    </button>
</form>
<?php endif; ?>
