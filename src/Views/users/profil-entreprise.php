<?php

use function App\Helpers\asset;
use function App\Helpers\e;

$formulaire = 'form-infos';
$saisie = $ouvert === $formulaire ? $saisieErreur : $infos;
$val = fn (string $champ): string => e((string) ($saisie[$champ] ?? ''));
$estEntreprise = true;
?>
<article class="fiche">
    <div class="fiche__banniere"></div>

    <header class="fiche__entete">
        <div class="fiche__avatar">
            <div class="profil__photo profil__photo--vide" aria-hidden="true">
                <?= e(mb_strtoupper(mb_substr($user->getPseudo(), 0, 2))) ?>
            </div>
        </div>
        <div class="fiche__identite">
            <h1 class="fiche__nom"><?= e($user->getPseudo()) ?></h1>
            <p class="fiche__formation">Entreprise<?= $entreprise->isCertifie() ? ' certifiée' : '' ?></p>
        </div>
    </header>

    <section class="fiche__section fiche__section--seule" data-bloc>
        <div class="fiche__titre">
            <h2>Informations</h2>
            <button class="fiche__action" type="button" data-ouvrir="form-infos" aria-label="Modifier mes informations"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier</button>
        </div>

        <ul class="fiche__infos" data-affichage>
            <li>Adresse : <?= e($entreprise->getAdresse()) ?></li>
            <li>SIRET : <?= e($entreprise->getSiret()) ?></li>
            <li>Contact : <?= e(ucfirst($user->getPrenom()) . ' ' . mb_strtoupper($user->getNom())) ?></li>
            <li>E-mail : <?= e($user->getEmail()) ?></li>
        </ul>

        <form class="form fiche__form" id="form-infos" action="?url=profil-enregistrer" method="post" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
            <?php require __DIR__ . '/_erreurs.php'; ?>
            <?php require __DIR__ . '/_champs-compte.php'; ?>

            <div class="form-field">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" maxlength="255" value="<?= $val('adresse') ?>" autocomplete="street-address" required>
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
    </section>
</article>

<script src="<?= asset('assets/js/profil.js') ?>"></script>
