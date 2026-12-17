<?php
use function App\Helpers\e;

$formulaire = 'form-infos';
$saisie = $ouvert === $formulaire ? $saisieErreur : $infos;
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
$aidePseudo = "(nom affiché de l'entreprise)";
?>
<form class="form fiche__form" id="form-infos" action="?url=profil-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" enctype="multipart/form-data" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
    <?php require __DIR__ . '/_erreurs.php'; ?>
    <?php require __DIR__ . '/_champs-compte.php'; ?>

    <div class="form-field">
        <label for="photo">Photo de profil <small>(JPG, PNG ou WebP, 5 Mo maximum)</small></label>
        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" data-fichier>
    </div>

    <?php if ($entreprise->getPhoto() !== null): ?>
        <label class="form-check">
            <input type="checkbox" name="photo_supprimer" value="1">
            Supprimer ma photo actuelle
        </label>
    <?php endif; ?>

    <div class="form-field">
        <label for="adresse">Adresse</label>
        <input type="text" name="adresse" id="adresse" maxlength="255" value="<?= $val('adresse') ?>" autocomplete="street-address" required>
    </div>

    <div class="form-field">
        <label for="siteinternet">Site internet <small>(lien, facultatif)</small></label>
        <input type="url" name="siteinternet" id="siteinternet" maxlength="255" placeholder="https://" value="<?= $val('siteinternet') ?>">
    </div>

    <div class="form-field">
        <label for="linkedin">LinkedIn <small>(lien, facultatif)</small></label>
        <input type="url" name="linkedin" id="linkedin" maxlength="255" placeholder="https://www.linkedin.com/company/…" value="<?= $val('linkedin') ?>">
    </div>

    <!-- Le SIRET identifie l'entreprise (et sa certification) : il ne se modifie pas ici -->
    <div class="form-field">
        <label for="siret">SIRET <small>(non modifiable)</small></label>
        <input type="text" id="siret" value="<?= e($entreprise->getSiret()) ?>" disabled>
    </div>

    <div class="actions">
        <button class="button button--primary" type="submit">Enregistrer</button>
        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
    </div>
</form>
