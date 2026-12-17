<?php
use function App\Helpers\asset;
use function App\Helpers\e;
/**
 * Champs du compte (table user), communs à l'inscription et à la modification du profil.
 * @var \Closure $val
 * @var string $aidePseudo  précision à côté du pseudo (vide pour un étudiant)
 */
?>
    <div class="form-row">
        <div class="form-field">
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" maxlength="100" value="<?= $val('prenom') ?>" autocomplete="given-name" data-format="prenom" required>
        </div>
        <div class="form-field">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" maxlength="100" value="<?= $val('nom') ?>" autocomplete="family-name" data-format="nom" required>
        </div>
    </div>
    <script src="<?= asset('assets/js/noms.js') ?>"></script>

    <div class="form-field">
        <label for="pseudo">Pseudo <small><?= e($aidePseudo ?? ($estEntreprise ? "(nom affiché de l'entreprise)" : '')) ?></small></label>
        <input type="text" name="pseudo" id="pseudo" maxlength="100" value="<?= $val('pseudo') ?>" autocomplete="nickname" required>
    </div>

    <div class="form-field">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" maxlength="150" value="<?= $val('email') ?>" autocomplete="email" required>
    </div>
