<?php
use function App\Helpers\asset;
use function App\Helpers\e;
/**
 * Champs du profil étudiant (table students), communs à l'inscription et à la modification du profil.
 * @var \Closure $val
 * @var array $saisie, $niveaux, $capacites, $recherches, $formations
 */
?>
    <div class="form-row">
        <div class="form-field">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance" value="<?= $val('date_naissance') ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-field">
            <label for="code_postal">Code postal <small data-ville-proche><?= $val('ville') !== '' ? '(' . $val('ville') . ')' : '' ?></small></label>
            <input type="text" name="code_postal" id="code_postal" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" value="<?= $val('code_postal') ?>" data-code-postal<?= $val('ville') === '' ? ' required' : '' ?>>
        </div>
    </div>

    <div class="form-row">
        <div class="form-field">
            <label for="formation">Formation</label>
            <select name="formation" id="formation" required>
                <option value="">— Choisir —</option>
                <?php foreach ($formations as $formation): ?>
                    <option value="<?= e($formation) ?>" <?= ($saisie['formation'] ?? '') === $formation ? 'selected' : '' ?>><?= e($formation) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="niveau">Niveau</label>
            <select name="niveau" id="niveau" required>
                <option value="">— Choisir —</option>
                <?php foreach ($niveaux as $valeur => $libelle): ?>
                    <option value="<?= $valeur ?>" <?= (string) ($saisie['niveau'] ?? '') === (string) $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <fieldset class="form-niveaux">
        <legend>Mes compétences</legend>
        <?php foreach (['design' => 'Design', 'developpement' => 'Développement', 'marketing' => 'Marketing'] as $champ => $libelleChamp): ?>
            <div class="form-niveaux__ligne">
                <label for="<?= $champ ?>"><?= $libelleChamp ?></label>
                <select name="<?= $champ ?>" id="<?= $champ ?>" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($capacites as $valeur => $libelle): ?>
                        <option value="<?= $valeur ?>" <?= (string) ($saisie[$champ] ?? '') === (string) $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
    </fieldset>

    <fieldset class="form-recherche">
        <legend>Je recherche <small>(un ou les deux)</small></legend>
        <?php foreach (['Stage' => 'Un stage', 'Alternance' => 'Une alternance'] as $valeur => $libelle): ?>
            <label class="form-recherche__choix">
                <input type="checkbox" name="recherche_choix[]" value="<?= $valeur ?>" <?= in_array($saisie['recherche'] ?? '', [$valeur, 'Stage ou alternance'], true) ? 'checked' : '' ?>>
                <span><?= $libelle ?></span>
            </label>
        <?php endforeach; ?>
    </fieldset>

<script src="<?= asset('assets/js/ville.js') ?>"></script>
