<?php

use function App\Helpers\e;
use function App\Helpers\utilisateurConnecte;

$cibleId = $student->getUserId();
$ciblePseudo = $student->getPseudo();
$cibleMasque = $student->isMasque();
$cibleRetour = $retourAdmin;
?>
<?php if ($cibleId !== utilisateurConnecte()['id']): ?>
<details class="admin-menu">
    <summary aria-label="Administrer le profil de <?= e($ciblePseudo) ?>" title="Administrer">
        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg>
    </summary>
    <div class="admin-menu__liste admin-actions">
        <a href="?url=mon-profil&compte=<?= $cibleId ?>">Gérer le profil</a>
        <?php require __DIR__ . '/_actions.php'; ?>
    </div>
</details>
<?php endif; ?>
