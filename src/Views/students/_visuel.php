<?php
/** Grande image d'une carte : le projet phare de l'étudiant, sinon ses initiales. */

use function App\Helpers\cheminUploads;
use function App\Helpers\couleurProfil;
use function App\Helpers\e;

$imageProjet = $imagesProjets[$student->getId()] ?? null;
?>
<?php if ($imageProjet !== null && is_file(cheminUploads('projets') . $imageProjet)): ?>
    <img class="profil__photo" src="assets/uploads/projets/<?= e($imageProjet) ?>" alt="Projet phare de <?= e($student->getPseudo()) ?>" draggable="false">
<?php else: ?>
    <div class="profil__photo profil__photo--vide profil__photo--<?= couleurProfil($student->getId()) ?>" aria-hidden="true">
        <?= e(mb_strtoupper(mb_substr($student->getPseudo(), 0, 2))) ?>
    </div>
<?php endif; ?>
