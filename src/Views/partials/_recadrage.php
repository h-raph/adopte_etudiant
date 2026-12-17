<form class="recadrage__envoi" action="?url=image-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" enctype="multipart/form-data" data-form-image>
    <input type="hidden" name="type" value="photo">
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" hidden>
</form>

<dialog class="recadrage" data-recadrage aria-labelledby="recadrage-titre">
    <div class="recadrage__contenu">
        <h2 class="recadrage__titre" id="recadrage-titre" data-titre>Recadrer votre photo</h2>

        <div class="recadrage__scene" data-scene>
            <img class="recadrage__image" src="" alt="" draggable="false" data-image>
            <div class="recadrage__cadre" data-cadre></div>
        </div>

        <label class="recadrage__zoom">
            <span>Zoom</span>
            <input type="range" min="1" max="4" step="0.01" value="1" data-zoom>
        </label>

        <p class="recadrage__aide">Glissez l'image pour la placer dans le cadre.</p>

        <div class="recadrage__actions">
            <button class="recadrage__annuler" type="button" data-annuler>Annuler</button>
            <button class="recadrage__valider" type="button" data-valider>Enregistrer</button>
        </div>
    </div>
</dialog>
