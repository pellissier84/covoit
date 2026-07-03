<?php

/** @var yii\web\View $this */
/** @var app\models\Reservation[] $reservations */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Mes réservations';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reservation-mes-reservations">
    <div class="container">
        <h1 class="mb-4">🎫 Mes réservations</h1>

        <?php if (empty($reservations)): ?>
            <div class="alert alert-info text-center">
                <h4>📭 Vous n'avez aucune réservation</h4>
                <p class="mb-3">Commencez par rechercher un voyage qui vous intéresse.</p>
                <?= Html::a('🔍 Rechercher un voyage', ['/recherche/index'], [
                    'class' => 'btn btn-primary'
                ]) ?>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($reservations as $index => $reservation): ?>
                    <div class="col-md-6 mb-4" style="animation-delay: <?= ($index % 4) * 0.1 ?>s">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-success text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <?= Html::encode($reservation->voyage0->trajet0->depart ?? 'N/A') ?> 
                                        → 
                                        <?= Html::encode($reservation->voyage0->trajet0->arrivee ?? 'N/A') ?>
                                    </h5>
                                    <span class="badge bg-light text-dark">
                                        <?= $reservation->voyage0->heuredepart ?>h00
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Conducteur :</strong> 
                                            <?= Html::encode($reservation->voyage0->conducteur0->pseudo ?? 'N/A') ?>
                                        </p>
                                        <p class="mb-1"><strong>Réservation # :</strong> <?= $reservation->id ?></p>
                                        <p class="mb-1"><strong>Places réservées :</strong> 
                                            <span class="badge bg-primary"><?= $reservation->nbplaceresa ?></span>
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Distance :</strong> <?= $reservation->voyage0->trajet0->distance ?? 'N/A' ?> km</p>
                                        <p class="mb-1"><strong>Tarif :</strong> <?= $reservation->voyage0->tarif ?> €/km</p>
                                        <p class="mb-1"><strong>Coût total :</strong> 
                                            <span class="fw-bold text-success">
                                                <?= Yii::$app->formatter->asCurrency($reservation->calculerCoutReservation()) ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                
                                <?php if ($reservation->voyage0->contraintes): ?>
                                    <div class="alert alert-warning mt-3 mb-0 p-2">
                                        <small><strong>Contraintes :</strong> <?= Html::encode($reservation->voyage0->contraintes) ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        ID: <?= $reservation->id ?>
                                    </small>
                                    
                                    <?= Html::a('❌ Annuler', ['cancel', 'id' => $reservation->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data' => [
                                            'confirm' => 'Êtes-vous sûr de vouloir annuler cette réservation ?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($reservations) > 4): ?>
                <div class="text-center mt-4">
                    <p class="text-muted">
                        <small>Affichage de <?= count($reservations) ?> réservation(s)</small>
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>