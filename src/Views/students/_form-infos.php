<?php
use function App\Helpers\e;

$formulaire = 'form-infos';
$saisie = $ouvert === $formulaire ? $saisieErreur : $infos;
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
$estEntreprise = false;
?>
<form class="form fiche__form" id="<?= $formulaire ?>" action="?url=profil-enregistrer" method="post" enctype="multipart/form-data" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
    <?php require __DIR__ . '/../users/_erreurs.php'; ?>
    <input type="hidden" name="section" value="infos">

    <?php require __DIR__ . '/../users/_champs-compte.php'; ?>
    <?php require __DIR__ . '/../users/_champs-etudiant.php'; ?>

    <div class="form-field">
        <label for="portfolio">Portfolio <small>(lien, facultatif)</small></label>
        <input type="url" name="portfolio" id="portfolio" maxlength="255" placeholder="https://" value="<?= $val('portfolio') ?>">
    </div>

    <div class="form-field">
        <label for="cv">CV <small>(PDF, 5 Mo maximum, visible par tous les visiteurs)</small></label>
        <input type="file" name="cv" id="cv" accept="application/pdf" data-fichier>
    </div>

    <?php if ($student->getCv() !== null): ?>
        <label class="form-check">
            <input type="checkbox" name="cv_supprimer" value="1">
            Supprimer mon CV actuel
        </label>
    <?php endif; ?>

    <label class="form-check">
        <input type="checkbox" name="disponible" value="1" <?= $saisie['disponible'] ? 'checked' : '' ?>>
        Je suis disponible : mon profil est visible dans les recherches
    </label>

    <div class="actions">
        <button class="button button--primary" type="submit">Enregistrer</button>
        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
    </div>
</form>
