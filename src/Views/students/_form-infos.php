<?php
use function App\Helpers\e;

$formulaire = 'form-infos';
$saisie = $ouvert === $formulaire ? $saisieErreur : $infos;
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
$estEntreprise = false;
?>
<form class="form fiche__form" id="<?= $formulaire ?>" action="?url=profil-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" enctype="multipart/form-data" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
    <?php require __DIR__ . '/../users/_erreurs.php'; ?>
    <input type="hidden" name="section" value="infos">

    <?php require __DIR__ . '/../users/_champs-compte.php'; ?>
    <?php require __DIR__ . '/../users/_champs-etudiant.php'; ?>

    <div class="form-field">
        <label for="portfolio">Portfolio <small>(lien, facultatif)</small></label>
        <input type="url" name="portfolio" id="portfolio" maxlength="255" placeholder="https://" value="<?= $val('portfolio') ?>">
    </div>

    <div class="form-field">
        <label for="photo">Photo de profil <small>(JPG, PNG ou WebP, 5 Mo maximum)</small></label>
        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" data-fichier>
    </div>

    <?php if ($student->getPhoto() !== null): ?>
        <label class="form-check">
            <input type="checkbox" name="photo_supprimer" value="1">
            Supprimer ma photo actuelle
        </label>
    <?php endif; ?>

    <div class="form-field">
        <label for="banniere">Bannière <small>(JPG, PNG ou WebP, 5 Mo maximum)</small></label>
        <input type="file" name="banniere" id="banniere" accept="image/jpeg,image/png,image/webp" data-fichier>
    </div>

    <?php if ($student->getBanniere() !== null): ?>
        <label class="form-check">
            <input type="checkbox" name="banniere_supprimer" value="1">
            Supprimer ma bannière actuelle
        </label>
    <?php endif; ?>

    <div class="actions">
        <button class="button button--primary" type="submit">Enregistrer</button>
        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
    </div>
</form>
