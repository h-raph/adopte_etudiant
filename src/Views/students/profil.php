<?php
/**
 * Page profil : publique (?url=profil&id=…) ou « Mon profil » ($estMoi), avec les boutons de modification.
 * Un bouton [data-ouvrir="id"] ouvre le formulaire à la place du [data-affichage] du même [data-bloc]
 * (voir assets/js/profil.js).
 */

use App\Models\User;

use function App\Helpers\asset;
use function App\Helpers\e;

$portfolio = $student->getPortfolio();
$banniere = $student->getBanniere();
?>
<?php if (($compteAdmin ?? null) !== null): ?>
    <?php require __DIR__ . '/../admin/_barre.php'; ?>
<?php elseif ($masque ?? false): ?>
    <p class="message message-error admin-masque">Votre compte a été masqué par un administrateur : les autres utilisateurs ne peuvent plus le voir.</p>
<?php endif; ?>
<article class="fiche fiche--etudiant">
    <?php if (($retour ?? null) !== null): ?>
        <a class="fiche__retour" href="<?= e($retour) ?>" aria-label="Retour à la galerie"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    <?php endif; ?>
    <div class="fiche__banniere-zone">
        <?php if ($banniere !== null): ?>
            <img class="fiche__banniere fiche__banniere--image" src="<?= e(asset('assets/img/etudiants/' . $banniere)) ?>" alt="">
        <?php else: ?>
            <div class="fiche__banniere"></div>
        <?php endif; ?>
        <?php if ($estMoi): ?>
            <button class="fiche__changer fiche__changer--banniere" type="button" data-changer-image="banniere" aria-label="Modifier la bannière" title="Modifier la bannière"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></button>
        <?php endif; ?>
    </div>

    <header class="fiche__entete">
        <div class="fiche__avatar-zone">
            <div class="fiche__avatar">
                <?php require __DIR__ . '/_photo.php'; ?>
            </div>
            <?php if ($estMoi): ?>
                <button class="fiche__changer fiche__changer--photo" type="button" data-changer-image="photo" aria-label="Modifier la photo de profil" title="Modifier la photo de profil"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></button>
            <?php endif; ?>
        </div>
        <div class="fiche__identite">
            <h1 class="fiche__nom"><?= e($student->getPseudo()) ?></h1>
            <p class="fiche__formation"><?= e($student->getFormation()) ?> - <?= e($student->getNiveauLabel()) ?></p>
        </div>

        <?php if (!$estMoi): ?>
            <div class="fiche__message">
                <?php if ($role === User::ROLE_ENTREPRISE): ?>
                    <a class="action__rond action__rond--message" href="?url=messages&avec=<?= $student->getId() ?>" aria-label="Envoyer un message à <?= e($student->getPseudo()) ?>">
                        <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </a>
                <?php else: ?>
                    <span class="info-bulle info-bulle--gauche" data-info="Réservé aux entreprises : seules les entreprises peuvent contacter un étudiant.">
                        <button class="action__rond" type="button" aria-disabled="true" aria-label="Envoyer un message (réservé aux entreprises)">
                            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        </button>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($estMoi): ?>
        <form class="recherche" action="?url=recherche-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post">
            <fieldset class="recherche__groupe">
                <legend class="recherche__titre">Je recherche</legend>
                <div class="recherche__curseur">
                    <?php foreach (['Stage' => 'Un stage', 'Stage ou alternance' => 'Les deux', 'Alternance' => 'Une alternance'] as $valeur => $libelle): ?>
                        <label class="recherche__choix">
                            <input type="radio" name="recherche" value="<?= e($valeur) ?>" <?= $student->getRecherche() === $valeur ? 'checked' : '' ?> data-envoi-auto>
                            <span><?= e($libelle) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <noscript><button class="fiche__action" type="submit">Enregistrer</button></noscript>
        </form>
    <?php else: ?>
        <p class="recherche recherche--badge">En recherche <strong><?= e($student->getRechercheLabel()) ?></strong></p>
    <?php endif; ?>

    <?php if ($estMoi): ?>
        <form class="dispo" action="?url=disponible-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post">
            <label class="dispo__switch">
                <input type="checkbox" name="disponible" value="1" role="switch" <?= $student->isDisponible() ? 'checked' : '' ?> data-envoi-auto>
                <span class="dispo__piste" aria-hidden="true"></span>
                <span class="dispo__texte"><?= $student->isDisponible() ? 'Disponible' : 'Indisponible' ?></span>
            </label>
            <noscript><button class="fiche__action" type="submit">Enregistrer</button></noscript>
        </form>
        <?php if (!$student->isDisponible()): ?>
            <p class="fiche__masque">Votre profil est indisponible : il n'apparaît plus dans les listes. Les entreprises avec qui vous échangez vous voient en grisé.</p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="fiche__contact" data-bloc>
        <div class="fiche__contact-ligne" data-affichage>
            <ul class="fiche__liens">
                <li>Portfolio :
                    <?php if ($portfolio): ?>
                        <a href="<?= e($portfolio) ?>" target="_blank" rel="noopener nofollow"><?= e($portfolio) ?></a>
                    <?php else: ?>
                        non renseigné
                    <?php endif; ?>
                </li>
            </ul>
            <?php if ($estMoi): ?>
                <button class="fiche__action" type="button" data-ouvrir="form-infos"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier mes infos</button>
            <?php endif; ?>
        </div>
        <?php if ($estMoi) {
            require __DIR__ . '/_form-infos.php';
        } ?>
    </div>

    <div class="fiche__corps">
        <section class="fiche__section" data-bloc>
            <div class="fiche__titre">
                <h2>Biographie</h2>
                <?php if ($estMoi): ?>
                    <button class="fiche__action" type="button" data-ouvrir="form-bio" aria-label="Modifier la biographie"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier</button>
                <?php endif; ?>
            </div>
            <p data-affichage><?= nl2br(e($student->getDescription())) ?></p>

            <?php if ($estMoi): ?>
                <?php $formulaire = 'form-bio'; ?>
                <form class="form fiche__form" id="form-bio" action="?url=profil-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
                    <?php require __DIR__ . '/../users/_erreurs.php'; ?>
                    <input type="hidden" name="section" value="bio">
                    <div class="form-field">
                        <label for="description">Présentation</label>
                        <textarea name="description" id="description" rows="5" required><?= e($ouvert === $formulaire ? $saisieErreur['description'] : $student->getDescription()) ?></textarea>
                    </div>
                    <div class="actions">
                        <button class="button button--primary" type="submit">Enregistrer</button>
                        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>

        <div class="fiche__plus" id="fiche-plus"<?= $estMoi ? '' : ' hidden' ?>>
            <section class="fiche__section fiche__section--experiences" data-bloc>
                <div class="fiche__titre fiche__titre--rose">
                    <h2>Expériences</h2>
                    <?php if ($estMoi): ?>
                        <button class="fiche__action fiche__action--ajouter" type="button" data-ouvrir="form-experience-0" aria-label="Ajouter une expérience"><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M7 1v12M1 7h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> Ajouter</button>
                    <?php endif; ?>
                </div>

                <?php if ($estMoi) {
                    $experience = null;
                    require __DIR__ . '/_form-experience.php';
                } ?>

                <?php if ($experiences === []): ?>
                    <p class="fiche__vide">Aucune expérience renseignée pour le moment.</p>
                <?php else: ?>
                    <ul class="fiche__experiences">
                        <?php foreach ($experiences as $experience): ?>
                            <li data-bloc>
                                <div data-affichage>
                                    <div class="fiche__poste">
                                        <h3><?= e($experience->getPoste()) ?></h3>
                                        <?php if ($estMoi): ?>
                                            <button class="fiche__icone" type="button" data-ouvrir="form-experience-<?= $experience->getId() ?>" aria-label="Modifier <?= e($experience->getPoste()) ?>"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></button>
                                            <form action="?url=experience-supprimer<?= $suffixeAdmin ?? '' ?>" method="post" data-confirmer="Supprimer cette expérience ?">
                                                <input type="hidden" name="id" value="<?= $experience->getId() ?>">
                                                <button class="fiche__icone fiche__icone--supprimer" type="submit" aria-label="Supprimer <?= e($experience->getPoste()) ?>"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 11v5M14 11v5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <p class="fiche__entreprise">
                                        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V3h14v18zM3 21h18M10 21v-4h4v4M9 7h1.5M13.5 7H15M9 10.5h1.5M13.5 10.5H15M9 14h1.5M13.5 14H15" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                                        <span><?= e($experience->getEntreprise()) ?></span>
                                    </p>
                                    <p><?= e($experience->getPeriode()) ?></p>
                                </div>
                                <?php if ($estMoi) {
                                    require __DIR__ . '/_form-experience.php';
                                } ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="fiche__section fiche__section--competences" data-bloc>
                <div class="fiche__titre fiche__titre--rose">
                    <h2>Compétences &amp; outils</h2>
                </div>

                <div data-affichage>
                    <?php if ($estMoi): ?>
                        <button class="fiche__action fiche__action--large" type="button" data-ouvrir="form-competences" aria-label="Modifier les compétences"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg> Modifier</button>
                    <?php endif; ?>
                    <?php if ($competences === []): ?>
                        <p class="fiche__vide">Aucune compétence renseignée pour le moment.</p>
                    <?php else: ?>
                        <ul class="fiche__competences" id="liste-competences">
                            <?php foreach ($competences as $competence): ?>
                                <li><?= e($competence) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (count($competences) > 10): ?>
                            <button class="fiche__voir-competences" type="button" aria-expanded="false" aria-controls="liste-competences" data-voir-competences>Voir plus (<?= count($competences) - 10 ?>)</button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <?php if ($estMoi): ?>
                    <form class="form fiche__form" id="form-competences" action="?url=profil-enregistrer<?= $suffixeAdmin ?? '' ?>" method="post" data-form hidden>
                        <input type="hidden" name="section" value="competences">
                        <div class="filtres__puces">
                            <?php foreach ($skills as $id => $competence): ?>
                                <label class="puce">
                                    <input type="checkbox" name="competences[]" value="<?= $id ?>" <?= in_array($competence, $competences, true) ? 'checked' : '' ?>>
                                    <span><?= e($competence) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <div class="actions">
                        <button class="button button--primary" type="submit">Enregistrer</button>
                        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
                    </div>
                    </form>
                <?php endif; ?>
            </section>
        </div>

        <?php if (!$estMoi): ?>
            <button class="fiche__bouton" type="button" aria-expanded="false" aria-controls="fiche-plus" data-voir-plus>En savoir plus</button>
        <?php endif; ?>

        <section class="fiche__section" data-bloc>
            <div class="fiche__titre fiche__titre--simple">
                <h2>Projets phare</h2>
                <?php if ($estMoi): ?>
                    <button class="fiche__icone" type="button" data-ouvrir="form-projet" aria-label="Modifier les projets"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-5L16.5 3.5a2.1 2.1 0 0 1 3 0l1 1a2.1 2.1 0 0 1 0 3L9 19z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></button>
                <?php endif; ?>
            </div>

            <?php if ($estMoi): ?>
                <?php $formulaire = 'form-projet'; ?>
                <form class="form fiche__form" id="form-projet" action="?url=projet-ajouter<?= $suffixeAdmin ?? '' ?>" method="post" enctype="multipart/form-data" data-form<?= $ouvert === $formulaire ? '' : ' hidden' ?>>
                    <?php require __DIR__ . '/../users/_erreurs.php'; ?>
                    <div class="form-field">
                        <label for="image">Image <small>(JPG, PNG ou WebP, 5 Mo maximum)</small></label>
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" data-fichier required>
                    </div>
                    <div class="actions">
                        <button class="button button--primary" type="submit">Enregistrer</button>
                        <button class="button button--annuler" type="button" data-fermer>Annuler</button>
                    </div>
                </form>
            <?php endif; ?>

            <?php if ($student->getProjet() === null): ?>
                <p class="fiche__vide">Aucun projet renseigné pour le moment.</p>
            <?php else: ?>
                <ul class="fiche__projets">
                        <li>
                            <img src="assets/img/projets/<?= e($student->getProjet()) ?>" alt="Projet phare de <?= e($student->getPseudo()) ?>" loading="lazy">
                            <?php // La poubelle n'apparaît que quand on modifie les projets (voir _fiche.scss) ?>
                            <?php if ($estMoi): ?>
                                <form action="?url=projet-supprimer<?= $suffixeAdmin ?? '' ?>" method="post" data-confirmer="Supprimer ce projet ?">
                                    <button class="fiche__icone fiche__icone--supprimer" type="submit" aria-label="Supprimer le projet"><svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 11v5M14 11v5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                                </form>
                            <?php endif; ?>
                        </li>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</article>

<?php if (($recommandations ?? []) !== []): ?>
    <section class="pepites pepites--profil">
        <h2 class="pepites__title">D'autres pépites</h2>
        <ul class="pepites__liste">
            <?php foreach ($recommandations as $student): ?>
                <li>
                    <a class="pepite" href="?url=profil&id=<?= $student->getId() ?>">
                        <span class="pepite__visuel"><?php require __DIR__ . '/_photo.php'; ?></span>
                        <strong class="pepite__nom"><?= e($student->getPseudo()) ?></strong>
                        <span class="pepite__formation"><?= e($student->getFormation()) ?></span>
                        <?php if (($themes[$student->getId()] ?? []) !== []): ?>
                            <span class="pepite__themes"><?= e(implode(' · ', $themes[$student->getId()])) ?></span>
                        <?php endif; ?>
                        <span class="pepite__recherche"><?= e($student->getRecherche()) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($estMoi): ?>
    <?php require __DIR__ . '/../partials/_recadrage.php'; ?>
    <script src="<?= asset('assets/js/recadrage.js') ?>"></script>
<?php endif; ?>
<script src="<?= asset('assets/js/profil.js') ?>"></script>
