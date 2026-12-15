<?php

use function App\Helpers\e;

$photo = $student->getPhoto();
$cheminPhoto = __DIR__ . '/../../../public/assets/img/etudiants/' . $photo;
?>
<?php if ($photo !== null && $photo !== '' && is_file($cheminPhoto)): ?>
    <img class="profil__photo" src="assets/img/etudiants/<?= e($photo) ?>" alt="" draggable="false">
<?php else: ?>
    <div class="profil__photo profil__photo--vide" aria-hidden="true">
        <?= e(mb_strtoupper(mb_substr($student->getPseudo(), 0, 2))) ?>
    </div>
<?php endif; ?>
