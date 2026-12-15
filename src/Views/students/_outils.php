<?php

use function App\Helpers\e;

$vueGrille = ($vue ?? '') === 'grille';
$nbFiltres = count($filtres['niveau']) + count($filtres['formation']) + count($filtres['recherche']);
?>
<div class="outils">
    <button class="outils__filtrer" type="button" data-ouvrir-filtres>
        <svg width="18" height="14" viewBox="0 0 18 14" aria-hidden="true"><path d="M1 1h16M4 7h10M7 13h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Filtrer<?php if ($nbFiltres > 0): ?> <span class="outils__nombre"><?= $nbFiltres ?></span><?php endif; ?>
    </button>

    <?php if ($vueGrille): ?>
        <a class="outils__vue" href="?url=etudiants&<?= e($requete) ?>" aria-label="Afficher un profil à la fois">
            <svg width="16" height="20" viewBox="0 0 16 20" aria-hidden="true"><rect x="1" y="1" width="14" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        </a>
    <?php else: ?>
        <a class="outils__vue" href="?url=etudiants&vue=grille&<?= e($requete) ?>" aria-label="Afficher la grille des profils">
            <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="7" height="7"/><rect x="12" y="1" width="7" height="7"/><rect x="1" y="12" width="7" height="7"/><rect x="12" y="12" width="7" height="7"/></g></svg>
        </a>
    <?php endif; ?>
</div>

<dialog class="filtres" id="filtres">
    <form class="filtres__form" action="" method="get">
        <input type="hidden" name="url" value="etudiants">
        <?php if ($vueGrille): ?>
            <input type="hidden" name="vue" value="grille">
        <?php endif; ?>

        <div class="filtres__poignee"></div>

        <div class="filtres__entete">
            <h2 class="filtres__titre">Filtres</h2>
            <button class="filtres__fermer" type="button" data-fermer-filtres aria-label="Fermer les filtres">
                <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 2l14 14M16 2L2 16" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            </button>
        </div>

        <fieldset class="filtres__groupe">
            <legend class="filtres__legende">Années d'études</legend>
            <div class="filtres__puces">
                <?php foreach ($annees as $valeur => $libelle): ?>
                    <label class="puce">
                        <input type="checkbox" name="niveau[]" value="<?= $valeur ?>" <?= in_array($valeur, $filtres['niveau'], true) ? 'checked' : '' ?>>
                        <span><?= e($libelle) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset class="filtres__groupe">
            <legend class="filtres__legende">Spécialités</legend>
            <div class="filtres__puces">
                <?php foreach ($formations as $formation): ?>
                    <label class="puce">
                        <input type="checkbox" name="formation[]" value="<?= e($formation) ?>" <?= in_array($formation, $filtres['formation'], true) ? 'checked' : '' ?>>
                        <span><?= e($formation) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset class="filtres__groupe">
            <legend class="filtres__legende">Type de contrat</legend>
            <div class="filtres__puces">
                <?php foreach ($recherches as $recherche): ?>
                    <label class="puce">
                        <input type="checkbox" name="recherche[]" value="<?= e($recherche) ?>" <?= in_array($recherche, $filtres['recherche'], true) ? 'checked' : '' ?>>
                        <span><?= e($recherche) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="filtres__actions">
            <a class="filtres__effacer" href="?url=etudiants<?= $vueGrille ? '&vue=grille' : '' ?>">Tout effacer</a>
            <?php if (!$vueGrille): ?>
                <button class="filtres__recommencer" type="submit" formaction="?url=recommencer" formmethod="post">Recommencer</button>
            <?php endif; ?>
            <button class="filtres__appliquer" type="submit">Appliquer</button>
        </div>
    </form>
</dialog>
