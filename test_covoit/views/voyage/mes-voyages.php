<?php

/** @var yii\web\View $this */
/** @var app\models\Voyage[] $voyages */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Mes voyages proposés';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="voyage-mes-voyages">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>🚗 Mes voyages proposés</h1>
            <?= Html::a('➕ Proposer un nouveau voyage', ['create'], [
                'class' => 'btn btn-success'
            ]) ?>
        </div>

        <?php if (empty($voyages)): ?>
            <div class="alert alert-info text-center">
                <h4>📭 Vous n'avez pas encore proposé de voyage</h4>
                <p class="mb-3">Commencez par proposer votre premier voyage de covoiturage.</p>
                <?= Html::a('Proposer mon premier voyage', ['create'], [
                    'class' => 'btn btn-primary'
                ]) ?>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($voyages as $voyage): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <?= Html::encode($voyage->trajet0->depart ?? 'N/A') ?>
                                        →
                                        <?= Html::encode($voyage->trajet0->arrivee ?? 'N/A') ?>
                                    </h5>
                                    <span class="badge bg-light text-dark">
                                        <?= $voyage->heuredepart ?>h00
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Distance :</strong> <?= $voyage->trajet0->distance ?? 'N/A' ?> km</p>
                                        <p class="mb-1"><strong>Tarif :</strong> <?= $voyage->tarif ?> €/km</p>
                                        <p class="mb-1"><strong>Coût/passager :</strong>
                                            <?= Yii::$app->formatter->asCurrency($voyage->calculerCoutParPassager()) ?>
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Places :</strong> <?= $voyage->nbplacedispo ?> places</p>
                                        <p class="mb-1"><strong>Bagages :</strong> <?= $voyage->nbbagage ?> max</p>
                                        <p class="mb-1"><strong>Places restantes :</strong>
                                            <span class="badge <?= $voyage->getRemainingPlaces() > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $voyage->getRemainingPlaces() ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <?php if ($voyage->contraintes): ?>
                                    <div class="alert alert-warning mt-3 mb-0 p-2">
                                        <small><strong>Contraintes :</strong> <?= Html::encode($voyage->contraintes) ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="d-flex justify-content-between">
                                    

                                    <?= Html::a('🗑️ Supprimer', ['delete', 'id' => $voyage->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data' => [
                                            'confirm' => 'Êtes-vous sûr de vouloir supprimer ce voyage ?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>

                                    <span class="text-muted">
                                        <?= count($voyage->reservations) ?> réservation(s)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

