<?php
use yii\helpers\Html;
?>

<?php if (empty($voyages)): ?>
    <div class="alert alert-warning">
        <h5>Aucun voyage trouvé</h5>
        <p class="mb-0">
            Aucun voyage ne correspond à vos critères :<br>
            - Trajet : <?= $trajet->depart ?> → <?= $trajet->arrivee ?><br>
            - Minimum <?= $nbPassagersDemande ?> place(s) disponible(s)<br>
            - Minimum <?= $nbBagagesDemande ?> bagage(s) autorisé(s)
        </p>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <h5>Critères de recherche :</h5>
        <p class="mb-0">
            <strong>Trajet :</strong> <?= $trajet->depart ?> → <?= $trajet->arrivee ?> |
            <strong>Passagers :</strong> <?= $nbPassagersDemande ?> |
            <strong>Bagages :</strong> <?= $nbBagagesDemande ?>
        </p>
    </div>
    
    <div class="alert alert-success">
        <strong><?= count($voyages) ?> voyage(s) correspondant à vos critères</strong>
    </div>
    
    <div class="row">
        <?php foreach ($voyages as $voyageInfo): 
            $voyage = $voyageInfo['voyage'];
            $complet = $voyageInfo['est_complet'];
            $bagagesOK = $voyage->nbbagage >= $nbBagagesDemande;
        ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 <?= $complet ? 'border-danger' : 'border-success' ?>">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <strong><?= $voyageInfo['heure_depart'] ?></strong> - 
                                <?= $trajet->depart ?> → <?= $trajet->arrivee ?>
                            </h6>
                            <span class="badge <?= $complet ? 'bg-danger' : 'bg-success' ?>">
                                <?= $complet ? 'COMPLET' : 'DISPONIBLE' ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Informations de base -->
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-2"><small>Conducteur</small><br>
                                <strong><?= Html::encode($voyageInfo['conducteur']) ?></strong></p>
                            </div>
                            <div class="col-6">
                                <p class="mb-2"><small>Places</small><br>
                                <strong><?= $voyageInfo['places_restantes'] ?>/<?= $voyage->nbplacedispo ?></strong>
                                <?php if (!$complet): ?>
                                    <span class="badge bg-info">demande: <?= $nbPassagersDemande ?></span>
                                <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Détails supplémentaires -->
                        <div class="row mt-2">
                            <div class="col-6">
                                <p class="mb-2"><small>Bagages</small><br>
                                <strong><?= $voyage->nbbagage ?> max</strong>
                                <?= !$bagagesOK ? '<span class="badge bg-warning">insuffisant</span>' : '' ?>
                                </p>
                            </div>
                            <div class="col-6">
                                <p class="mb-2"><small>Coût total</small><br>
                                <strong class="text-success"><?= number_format($voyageInfo['cout_total'], 2) ?>€</strong></p>
                            </div>
                        </div>
                        
                        <!-- Contraintes -->
                        <?php if (!empty(trim($voyage->contraintes))): ?>
                            <div class="alert alert-warning mt-2 mb-0 p-2">
                                <small><strong>⚠️ Contraintes :</strong> <?= Html::encode($voyage->contraintes) ?></small>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Bouton réservation (uniquement si voyage disponible ET critères remplis) -->
                        <?php if (!$complet && $bagagesOK): ?>
                            <div class="text-center mt-3">
                                <?= Html::a(
                                    'Réserver ' . $nbPassagersDemande . ' place(s)',
                                    ['/reservation/create', 'id' => $voyage->id],
                                    ['class' => 'btn btn-success btn-sm']
                                ) ?>
                            </div>
                        <?php elseif ($complet): ?>
                            <div class="text-center mt-2">
                                <span class="badge bg-secondary">Voyage complet</span>
                            </div>
                        <?php elseif (!$bagagesOK): ?>
                            <div class="text-center mt-2">
                                <span class="badge bg-warning">Bagages insuffisants</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>