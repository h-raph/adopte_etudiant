<?php

use function App\Helpers\e;

$cibleId = $compteAdmin->getId();
$ciblePseudo = $compteAdmin->getPseudo();
$cibleMasque = $compteAdmin->isMasque();
$cibleRetour = '?url=mon-profil&compte=' . $cibleId;
?>
<div class="admin-barre">
    <p class="admin-barre__texte">
        Mode admin : vous modifiez le profil de <strong><?= e($ciblePseudo) ?></strong>
        <?php if ($cibleMasque): ?>
            <span class="admin-statut admin-statut--refusee">Masqué</span>
        <?php endif; ?>
    </p>
    <div class="admin-barre__actions admin-actions">
        <?php require __DIR__ . '/_actions.php'; ?>
    </div>
</div>
