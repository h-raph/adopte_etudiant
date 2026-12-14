<?php use function App\Helpers\utilisateurConnecte; ?>
<?php $user = utilisateurConnecte(); ?>

<h2 class="title">Adopte un étudiant</h2>

<?php if ($user): ?>
    <p>
        Vous êtes connecté en tant que <strong><?= e($user['pseudo']) ?></strong>
        (<?= e($user['prenom'] . ' ' . $user['nom']) ?>, compte <?= $user['role'] === 'entreprise' ? 'entreprise' : 'étudiant' ?>).
    </p>
<?php else: ?>
    <p>Trouvez le stagiaire, l'alternant ou le futur collaborateur qu'il vous faut.</p>
    <p>
        <a class="button" href="?url=connexion">Se connecter</a>
        <a class="button button--ghost" href="?url=inscription">Créer un compte</a>
    </p>
<?php endif; ?>
