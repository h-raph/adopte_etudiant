<?php

use function App\Helpers\e;

?>
<form action="?url=admin-masquer" method="post">
    <input type="hidden" name="user_id" value="<?= $cibleId ?>">
    <input type="hidden" name="retour" value="<?= e($cibleRetour) ?>">
    <button type="submit"><?= $cibleMasque ? 'Réafficher le compte' : 'Masquer le compte' ?></button>
</form>
<form action="?url=admin-supprimer" method="post" data-confirmer-admin="Supprimer définitivement le compte de <?= e($ciblePseudo) ?> ? Ses images, messages et favoris seront effacés.">
    <input type="hidden" name="user_id" value="<?= $cibleId ?>">
    <input type="hidden" name="retour" value="<?= e($cibleRetour) ?>">
    <button class="admin-actions__supprimer" type="submit">Supprimer le compte</button>
</form>
