<?php

use App\Models\User;

use function App\Helpers\asset;
use function App\Helpers\e;

$vue = 'swipe';
$iconePortfolio = '<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';
?>
<section class="profils profils--swipe">
    <?php require __DIR__ . '/_outils.php'; ?>

    <div class="swipe">
    <div class="pile" data-pile>
        <div class="pile__vide">
            <p>Plus aucun profil à découvrir avec ces filtres.</p>
            <form action="?url=recommencer" method="post">
                <input type="hidden" name="retour" value="<?= e($requete) ?>">
                <button class="filtres__appliquer" type="submit">Recommencer</button>
            </form>
        </div>

        <?php foreach (array_reverse($students) as $student): ?>
            <article class="profil profil--swipe<?= $student === $students[0] ? ' is-dessus' : '' ?>" data-carte data-id="<?= $student->getId() ?>">
                <div class="profil__visuel">
                    <?php require __DIR__ . '/_photo.php'; ?>

                    <?php if ($peutFavori): ?>
                    <form class="profil__favori" action="?url=swipe" method="post" data-favori>
                        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                        <input type="hidden" name="choix" value="favori">
                        <input type="hidden" name="retour" value="<?= e($requete) ?>">
                        <button class="coeur" type="submit" aria-label="Ajouter <?= e($student->getPseudo()) ?> aux favoris">
                            <svg width="14" height="13" viewBox="0 0 24 22" aria-hidden="true"><path d="M12 20.5S2 14.5 2 7.5A5 5 0 0 1 12 5a5 5 0 0 1 10 2.5c0 7-10 13-10 13z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg>
                        </button>
                    </form>
                    <?php endif; ?>

                        <?php if ($estAdmin ?? false): ?>
                            <?php require __DIR__ . '/../admin/_menu-carte.php'; ?>
                        <?php endif; ?>
                    <?php if ($student->isMasque()): ?>
                        <span class="admin-statut admin-statut--refusee admin-statut--carte">Masqué</span>
                    <?php endif; ?>
                </div>

                <div class="profil__infos">
                    <h2 class="profil__nom">
                        <a class="profil__lien-nom" href="?url=profil&id=<?= $student->getId() ?>" draggable="false">
                            <span class="profil__avatar" aria-hidden="true"></span>
                            <?= e($student->getPseudo()) ?>
                        </a>
                    </h2>
                    <p class="profil__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>

                    <div class="profil__details">
                        <div class="profil__details-contenu">
                            <p class="profil__recherche">En recherche <?= e($student->getRechercheLabel()) ?></p>
                            <p class="profil__description"><?= e($student->getDescription()) ?></p>

                            <div class="profil__boutons">
                                <?php if ($student->getPortfolio()): ?>
                                    <a class="profil__portfolio" href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener" aria-label="Portfolio de <?= e($student->getPseudo()) ?>" draggable="false"><?= $iconePortfolio ?></a>
                                <?php else: ?>
                                    <span class="profil__portfolio" aria-disabled="true" aria-label="Pas de portfolio"><?= $iconePortfolio ?></span>
                                <?php endif; ?>
                                <a class="profil__contacter" href="?url=profil&id=<?= $student->getId() ?>" draggable="false">Voir le profil</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profil__actions">
                    <?php if ($peutFavori): ?>
                        <form class="action" action="?url=swipe" method="post" data-favori>
                            <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                            <input type="hidden" name="choix" value="favori">
                            <input type="hidden" name="retour" value="<?= e($requete) ?>">
                            <button class="action__rond action__rond--coeur" type="submit" aria-label="Ajouter <?= e($student->getPseudo()) ?> aux favoris">
                                <svg width="22" height="20" viewBox="0 0 24 22" aria-hidden="true"><path d="M12 20.5S2 14.5 2 7.5A5 5 0 0 1 12 5a5 5 0 0 1 10 2.5c0 7-10 13-10 13z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg>
                            </button>
                            <span class="action__libelle">Favori</span>
                        </form>
                    <?php endif; ?>

                    <?php if ($student->getPortfolio()): ?>
                        <a class="action" href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener" draggable="false">
                            <span class="action__rond"><?= $iconePortfolio ?></span>
                            <span class="action__libelle">Portfolio</span>
                        </a>
                    <?php else: ?>
                        <span class="action">
                            <span class="action__rond" aria-disabled="true"><?= $iconePortfolio ?></span>
                            <span class="action__libelle">Portfolio</span>
                        </span>
                    <?php endif; ?>

                    <?php if ($role === User::ROLE_ETUDIANT): ?>
                        <span class="action info-bulle info-bulle--gauche" data-info="Réservé aux entreprises : seules les entreprises peuvent contacter un étudiant.">
                            <button class="action__rond" type="button" aria-disabled="true" aria-label="Contacter">
                                <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                            </button>
                            <span class="action__libelle">Contacter</span>
                        </span>
                    <?php else: ?>
                        <a class="action" href="?url=<?= $role === User::ROLE_ENTREPRISE ? 'messages&avec=' . $student->getId() : 'connexion' ?>">
                            <span class="action__rond">
                                <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="action__libelle">Contacter</span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($students !== []): ?>
        <form class="choix" action="?url=swipe" method="post" data-choix>
            <input type="hidden" name="student_id" value="<?= $students[0]->getId() ?>">
            <input type="hidden" name="retour" value="<?= e($requete) ?>">

            <button class="choix__bouton choix__bouton--non" type="submit" name="choix" value="non" aria-label="Passer ce profil">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true"><path d="M4 4l18 18M22 4L4 22" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            </button>
            <button class="choix__bouton choix__bouton--oui" type="submit" name="choix" value="suivant" aria-label="Profil suivant">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true"><path d="M3 13h20M14 4l9 9-9 9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
    <?php endif; ?>
    </div>
</section>

<script src="<?= asset('assets/js/filtres.js') ?>"></script>
<script src="<?= asset('assets/js/swipe.js') ?>"></script>
