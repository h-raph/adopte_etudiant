<?php
/**
 * Petit rond à côté d'un pseudo : la photo, sinon les initiales.
 * $avatar : ['classe' => classe CSS du rond, 'photo' => nom du fichier ou null, 'initiales' => texte sans photo]
 */

use function App\Helpers\cheminPhoto;
use function App\Helpers\e;

$cheminAvatar = cheminPhoto($avatar['photo']);
?>
<?php if ($cheminAvatar !== null): ?>
    <img class="<?= $avatar['classe'] ?>" src="<?= e($cheminAvatar) ?>" alt="" draggable="false">
<?php else: ?>
    <span class="<?= $avatar['classe'] ?>" aria-hidden="true"><?= e($avatar['initiales']) ?></span>
<?php endif; ?>
