<?php

use function App\Helpers\cheminPhoto;
use function App\Helpers\couleurProfil;
use function App\Helpers\e;

$cheminPhoto = cheminPhoto($student->getPhoto());
?>
<?php if ($cheminPhoto !== null): ?>
    <img class="profil__photo" src="<?= e($cheminPhoto) ?>" alt="" draggable="false">
<?php else: ?>
    <div class="profil__photo profil__photo--vide profil__photo--<?= couleurProfil($student->getId()) ?>" aria-hidden="true">
        <?= e(mb_strtoupper(mb_substr($student->getPseudo(), 0, 2))) ?>
    </div>
<?php endif; ?>
