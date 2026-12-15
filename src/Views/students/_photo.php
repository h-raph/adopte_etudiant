<?php

use function App\Helpers\e;

$photo = $student->getPhoto();
$cheminPhoto = __DIR__ . '/../../../public/assets/img/etudiants/' . $photo;
?>
<?php if ($photo !== null && $photo !== '' && is_file($cheminPhoto)): ?>
    <img class="profil__photo" src="assets/img/etudiants/<?= e($photo) ?>" alt="" draggable="false">
<?php else: ?>
    <div class="profil__photo profil__photo--vide" aria-hidden="true">
        <?= e(mb_strtoupper(mb_substr($student->getPrenom(), 0, 1) . mb_substr($student->getNom(), 0, 1))) ?>
    </div>
<?php endif; ?>
