<?php
/**
 * Recouvre la photo ou la bannière : un clic ouvre le choix du fichier, qui est envoyé aussitôt.
 * $type : 'photo' ou 'banniere'
 */
?>
<form class="fiche__image-form" action="?url=profil-image" method="post" enctype="multipart/form-data">
    <input type="hidden" name="type" value="<?= $type ?>">
    <input class="fiche__image-champ" type="file" name="image" accept="image/jpeg,image/png,image/webp" title="JPG, PNG ou WebP, 5 Mo maximum" aria-label="<?= $type === 'photo' ? 'Modifier ma photo de profil' : 'Modifier ma bannière' ?>" data-fichier data-envoi-auto>
    <span class="fiche__image-icone" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24"><path d="M3 7h4l2-3h6l2 3h4v13H3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
    </span>
</form>
