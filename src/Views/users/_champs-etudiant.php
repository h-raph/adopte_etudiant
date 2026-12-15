<?php
use function App\Helpers\e;
/**
 * Champs du profil étudiant (table students), communs à l'inscription et à la modification du profil.
 * @var \Closure $val
 * @var array $saisie, $niveaux, $capacites, $recherches
 */
?>
    <div class="form-row">
        <div class="form-field">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance" value="<?= $val('date_naissance') ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-field">
            <label for="ville">Ville</label>
            <input type="text" name="ville" id="ville" maxlength="100" value="<?= $val('ville') ?>" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-field">
            <label for="formation">Formation</label>
            <input type="text" name="formation" id="formation" maxlength="100" placeholder="Bachelor Développement Web" value="<?= $val('formation') ?>" required>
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

    <div class="form-row">
        <?php foreach (['marketing' => 'Marketing', 'design' => 'Design', 'developpement' => 'Développement'] as $champ => $libelleChamp): ?>
            <div class="form-field">
                <label for="<?= $champ ?>"><?= $libelleChamp ?></label>
                <select name="<?= $champ ?>" id="<?= $champ ?>" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($capacites as $valeur => $libelle): ?>
                        <option value="<?= $valeur ?>" <?= (string) ($saisie[$champ] ?? '') === (string) $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="form-field">
        <label for="recherche">Je recherche</label>
        <select name="recherche" id="recherche" required>
            <option value="">— Choisir —</option>
            <?php foreach ($recherches as $recherche): ?>
                <option value="<?= e($recherche) ?>" <?= ($saisie['recherche'] ?? '') === $recherche ? 'selected' : '' ?>><?= e($recherche) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
