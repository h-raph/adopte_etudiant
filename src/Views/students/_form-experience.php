<?php
/**
 * Ajout ou modification d'une expérience.
 * @var ?\App\Models\Experience $experience   null pour un ajout
 */
use App\Models\Experience;

use function App\Helpers\e;

$idExperience = $experience?->getId() ?? 0;
$formulaire = 'form-experience-' . $idExperience;

if ($ouvert === $formulaire) {
    $saisie = $saisieErreur;
} else {
    [$debutAnnee, $debutMois] = $experience === null ? ['', ''] : explode('-', $experience->getDateDebut());
    [$finAnnee, $finMois] = $experience?->getDateFin() === null ? ['', ''] : explode('-', $experience->getDateFin());
    $saisie = [
        'poste' => $experience?->getPoste() ?? '',
        'entreprise' => $experience?->getEntreprise() ?? '',
        'debut_mois' => $debutMois,
        'debut_annee' => $debutAnnee,
        'fin_mois' => $finMois,
        'fin_annee' => $finAnnee,
        'en_cours' => $experience !== null && $experience->getDateFin() === null,
    ];
}
?>
<form class="form fiche__form" id="<?= $formulaire ?>" action="?url=experience-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
    <?php require __DIR__ . '/../users/_erreurs.php'; ?>
    <input type="hidden" name="id" value="<?= $idExperience ?>">

    <div class="form-field">
        <label for="poste-<?= $idExperience ?>">Poste</label>
        <input type="text" name="poste" id="poste-<?= $idExperience ?>" maxlength="150" placeholder="Caissier (CDI étudiant)" value="<?= e($saisie['poste']) ?>" required>
    </div>

    <div class="form-field">
        <label for="entreprise-<?= $idExperience ?>">Entreprise</label>
        <input type="text" name="entreprise" id="entreprise-<?= $idExperience ?>" maxlength="150" value="<?= e($saisie['entreprise']) ?>" required>
    </div>

    <?php foreach (['debut' => 'Début', 'fin' => 'Fin'] as $borne => $libelleBorne): ?>
        <div class="form-row"<?= $borne === 'fin' ? ' data-fin' : '' ?>>
            <div class="form-field">
                <label for="<?= $borne ?>-mois-<?= $idExperience ?>"><?= $libelleBorne ?> : mois</label>
                <select name="<?= $borne ?>_mois" id="<?= $borne ?>-mois-<?= $idExperience ?>" required>
                    <option value="">— Choisir —</option>
                    <?php foreach (Experience::MOIS as $numero => $mois): ?>
                        <option value="<?= $numero ?>" <?= (int) $saisie[$borne . '_mois'] === $numero ? 'selected' : '' ?>><?= ucfirst($mois) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="<?= $borne ?>-annee-<?= $idExperience ?>"><?= $libelleBorne ?> : année</label>
                <input type="number" name="<?= $borne ?>_annee" id="<?= $borne ?>-annee-<?= $idExperience ?>" min="1970" max="<?= (int) date('Y') + 1 ?>" value="<?= e($saisie[$borne . '_annee']) ?>" required>
            </div>
        </div>
    <?php endforeach; ?>

    <label class="form-check">
        <input type="checkbox" name="en_cours" value="1" data-en-cours <?= $saisie['en_cours'] ? 'checked' : '' ?>>
        J'y travaille toujours
    </label>

    <div class="actions">
        <button class="button button--primary" type="submit">Enregistrer</button>
        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
    </div>
</form>
