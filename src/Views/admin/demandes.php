<?php

use function App\Helpers\e;

?>
<section class="admin-demandes">
    <h2 class="title">Demandes de vérification</h2>

    <?php if ($enAttente === []): ?>
        <p class="admin-demandes__vide">Aucune demande en attente.</p>
    <?php else: ?>
        <ul class="admin-demandes__liste">
            <?php foreach ($enAttente as $demande): ?>
                <li class="admin-demande">
                    <div class="admin-demande__entete">
                        <a class="admin-demande__nom" href="?url=entreprise&id=<?= $demande->getEntrepriseId() ?>"><?= e($demande->getPseudo()) ?></a>
                        <span class="admin-demande__date"><?= e(date('d/m/Y H:i', strtotime($demande->getDateDemande()))) ?></span>
                    </div>
                    <p class="admin-demande__message"><?= e($demande->getMessage()) ?></p>
                    <a class="admin-demande__piece" href="?url=admin-piece&id=<?= $demande->getId() ?>" target="_blank" rel="noopener">Voir la pièce justificative</a>

                    <div class="admin-demande__actions">
                        <form action="?url=admin-accepter" method="post">
                            <input type="hidden" name="id" value="<?= $demande->getId() ?>">
                            <button class="button button--primary" type="submit">Accepter</button>
                        </form>

                        <details class="admin-demande__refus">
                            <summary class="button">Refuser</summary>
                            <form class="form" action="?url=admin-refuser" method="post">
                                <input type="hidden" name="id" value="<?= $demande->getId() ?>">
                                <div class="form-field">
                                    <label for="motif-<?= $demande->getId() ?>">Motif du refus <small>(<?= $motifMax ?> caractères maximum)</small></label>
                                    <textarea name="motif" id="motif-<?= $demande->getId() ?>" rows="3" maxlength="<?= $motifMax ?>" required></textarea>
                                </div>
                                <div class="form-field">
                                    <label for="delai-<?= $demande->getId() ?>">Délai avant une nouvelle demande</label>
                                    <select name="delai" id="delai-<?= $demande->getId() ?>">
                                        <?php foreach ($delais as $jours => $libelle): ?>
                                            <option value="<?= $jours ?>"><?= e($libelle) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button class="button button--danger" type="submit">Confirmer le refus</button>
                            </form>
                        </details>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($traitees !== []): ?>
        <h3 class="admin-demandes__sous-titre">Dernières demandes traitées</h3>
        <ul class="admin-demandes__historique">
            <?php foreach ($traitees as $demande): ?>
                <li>
                    <span class="admin-statut admin-statut--<?= e($demande->getStatut()) ?>"><?= $demande->getStatut() === 'acceptee' ? 'Acceptée' : 'Refusée' ?></span>
                    <strong><?= e($demande->getPseudo()) ?></strong>
                    <span class="admin-demande__date"><?= e(date('d/m/Y', strtotime($demande->getDateTraitement() ?? $demande->getDateDemande()))) ?></span>
                    <?php if ($demande->getMotifRefus() !== null): ?>
                        <span class="admin-demandes__motif"><?= e($demande->getMotifRefus()) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
