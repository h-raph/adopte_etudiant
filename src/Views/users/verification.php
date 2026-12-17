<?php

use function App\Helpers\e;

?>
<section class="page-form verification">
    <h2 class="title">Vérification de l'entreprise</h2>

    <?php if ($entreprise->isCertifie()): ?>
        <p class="message message-success">Votre entreprise est vérifiée. Le badge apparaît sur votre profil et dans vos messages.</p>
    <?php elseif ($derniere !== null && $derniere->isEnAttente()): ?>
        <div class="verification__etat">
            <p><strong>Demande en cours d'examen</strong> depuis le <?= e(date('d/m/Y', strtotime($derniere->getDateDemande()))) ?>.</p>
            <p class="verification__citation"><?= e($derniere->getMessage()) ?></p>
            <p>Vous pourrez envoyer une nouvelle demande une fois celle-ci traitée.</p>
        </div>
    <?php else: ?>
        <?php if ($derniere !== null && $derniere->getStatut() === 'refusee'): ?>
            <div class="message message-error verification__refus">
                <p><strong>Votre dernière demande a été refusée.</strong></p>
                <p><?= e($derniere->getMotifRefus()) ?></p>
                <?php if ($derniere->isBloquee()): ?>
                    <p>Nouvelle demande possible à partir du <?= e(date('d/m/Y à H:i', strtotime($derniere->getBloqueJusquAu()))) ?>.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($peutDemander): ?>
            <p class="verification__intro">Expliquez qui vous êtes et joignez un justificatif (Kbis, facture, attestation…). Un administrateur vérifiera votre demande.</p>

            <?php if ($erreurs !== []): ?>
                <ul class="message message-error">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="form" action="?url=verification" method="post" enctype="multipart/form-data">
                <div class="form-field">
                    <label for="message">Message <small>(<?= $messageMax ?> caractères maximum)</small></label>
                    <textarea name="message" id="message" rows="4" maxlength="<?= $messageMax ?>" required><?= e($saisie['message']) ?></textarea>
                </div>

                <div class="form-field">
                    <label for="piece">Pièce justificative <small>(PDF, JPG, PNG ou WebP, 5 Mo maximum)</small></label>
                    <input type="file" name="piece" id="piece" accept="application/pdf,image/jpeg,image/png,image/webp" required>
                </div>

                <button class="button button--primary" type="submit">Envoyer la demande</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</section>
