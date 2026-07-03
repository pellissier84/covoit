<?php

/** @var yii\web\View $this */
/** @var app\models\Reservation $model */
/** @var app\models\Voyage $voyage */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Réserver un voyage';
$this->params['breadcrumbs'][] = $this->title;

// Ajouter le fichier JavaScript spécifique
$this->registerJsFile('@web/js/reservation.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>

<div class="reservation-create" 
     data-prix-par-passager="<?= $voyage->calculerCoutParPassager() ?>"
     data-tarif="<?= $voyage->tarif ?>"
     data-distance="<?= $voyage->trajet0->distance ?? 0 ?>"
     data-places-max="<?= $voyage->getRemainingPlaces() ?>">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0">🚗 Réserver un voyage</h2>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Informations détaillées sur le voyage -->
                        <div class="alert alert-info">
                            <h5>📋 Informations complètes du voyage</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>🚗 Trajet :</strong> 
                                        <?= Html::encode($voyage->trajet0->depart ?? 'N/A') ?> 
                                        → 
                                        <?= Html::encode($voyage->trajet0->arrivee ?? 'N/A') ?>
                                    </p>
                                    <p><strong>📍 Distance :</strong> <?= $voyage->trajet0->distance ?? 'N/A' ?> km</p>
                                    <p><strong>🕐 Départ :</strong> <?= $voyage->heuredepart ?>h00</p>
                                    <p><strong>👤 Conducteur :</strong> <?= Html::encode($voyage->conducteur0->pseudo ?? 'N/A') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>💰 Tarif :</strong> <?= $voyage->tarif ?> €/km</p>
                                    <p><strong>🚘 Véhicule :</strong> 
                                        <?= Html::encode($voyage->marqueVehicule->marquev ?? 'N/A') ?> 
                                        (<?= Html::encode($voyage->typeVehicule->typev ?? 'Non spécifié') ?>)
                                    </p>
                                    <p><strong>🧳 Bagages max :</strong> <?= $voyage->nbbagage ?></p>
                                    <p><strong>🧑‍🤝‍🧑 Places restantes :</strong> 
                                        <span class="badge bg-success"><?= $voyage->getRemainingPlaces() ?></span>
                                        sur <?= $voyage->nbplacedispo ?> au total
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Contraintes dans un bloc séparé -->
                            <?php if ($voyage->contraintes && trim($voyage->contraintes) !== ''): ?>
                                <div class="mt-3 p-3 bg-light border rounded">
                                    <h6>📝 Contraintes du conducteur :</h6>
                                    <p class="mb-0"><?= Html::encode($voyage->contraintes) ?></p>
                                </div>
                            <?php else: ?>
                                <div class="mt-3 p-3 bg-light border rounded">
                                    <h6>📝 Contraintes :</h6>
                                    <p class="mb-0 text-muted">Aucune contrainte spécifique</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Calcul du coût -->
                        <div class="alert alert-warning">
                            <h6>💰 Calcul du coût</h6>
                            <p class="mb-2">
                                <strong>Coût par passager :</strong> 
                                <?= Yii::$app->formatter->asCurrency($voyage->calculerCoutParPassager()) ?>
                                (<?= $voyage->tarif ?> €/km × <?= $voyage->trajet0->distance ?? 'N/A' ?> km)
                            </p>
                            <p class="mb-0"><strong>Coût total estimé :</strong> 
                                <span id="cout-total-display" class="fw-bold text-success">
                                    <?= Yii::$app->formatter->asCurrency($voyage->calculerCoutParPassager()) ?>
                                </span>
                            </p>
                        </div>

                        <p class="text-muted mb-4">
                            Vous êtes sur le point de réserver des places sur ce voyage. 
                            Le prix total sera calculé en fonction du nombre de places réservées.
                        </p>

                        <?php $form = ActiveForm::begin([
                            'id' => 'reservation-form',
                        ]); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'nbplaceresa')->textInput([
                                    'type' => 'number',
                                    'min' => 1,
                                    'max' => $voyage->getRemainingPlaces(),
                                    'value' => 1,
                                    'class' => 'form-control',
                                    'id' => 'nb-places-input'
                                ])->label('Nombre de places à réserver') ?>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>💰 Coût total</label>
                                    <div class="input-group">
                                        <span class="input-group-text">€</span>
                                        <input type="text" class="form-control" id="cout-total-input" 
                                               value="<?= Yii::$app->formatter->asDecimal($voyage->calculerCoutParPassager(), 2) ?>" 
                                               readonly>
                                    </div>
                                    <small class="form-text text-muted">
                                        <span id="details-calcul"></span>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-4">
                            <h6>⚠️ Conditions de réservation</h6>
                            <ul class="mb-0">
                                <li>La réservation est définitive</li>
                                <li>Vous serez mis en contact avec le conducteur après la réservation</li>
                                <li>En cas d'annulation, merci de prévenir au moins 24h à l'avance</li>
                                <li>Respectez les contraintes indiquées par le conducteur</li>
                            </ul>
                        </div>

                        <div class="form-group mt-4">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <?= Html::a('← Retour à la recherche', ['/recherche/index'], [
                                    'class' => 'btn btn-secondary btn-lg'
                                ]) ?>
                                
                                <?= Html::submitButton('🚗 Confirmer la réservation', [
                                    'class' => 'btn btn-primary btn-lg',
                                    'name' => 'reserve-button'
                                ]) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>