<?php
use yii\helpers\Html;

/* @var $model app\models\Voyage */

$heureFormatted = $model->heuredepart !== null
    ? str_pad($model->heuredepart, 2, '0', STR_PAD_LEFT) . 'h00'
    : 'Heure non spécifiée';
    
$coutTotalPassager = $model->calculerCoutParPassager(); 
$placesRestantes = $model->getRemainingPlaces(); 

// Récupérer le nombre de passagers demandé depuis la recherche
$nbPassagersDemande = Yii::$app->request->post('RechercheTrajetForm')['nbPassagers'] ?? 1;
$nbPassagersDemande = (int)$nbPassagersDemande;
?>

<div class="voyage-item p-4 mb-4 border rounded-lg shadow-md bg-white transition-colors duration-150"
    style="border: 3px solid <?= $placesRestantes == 0 ? '#dc3545' : '#81c784' ?> !important;">
    <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
            <h2 class="h5 font-weight-bold text-primary mb-1">
                <?= Html::encode($model->trajet0->depart ?? 'Ville inconnue') ?>
                &rarr;
                <?= Html::encode($model->trajet0->arrivee ?? 'Ville inconnue') ?>
            </h2>

            <p class="text-sm text-gray-800">
                <span class="font-weight-bold">Départ :</span>
                <?= Html::encode($heureFormatted) ?>
            </p>
        </div>

        <div class="text-right ml-4">
            <div class="h4 font-weight-bolder text-success mb-1">
                <?= Yii::$app->formatter->asCurrency($coutTotalPassager) ?>
            </div>
            <p class="text-xs text-muted">par passager</p>
            
            <?php if ($placesRestantes == 0): ?>
                <!-- Voyage complet -->
                <button class="btn btn-danger btn-sm mt-2" disabled title="Ce voyage est complet">
                    ❌ Complet
                </button>
            <?php elseif ($placesRestantes >= $nbPassagersDemande): ?>
                <!-- Assez de places pour la demande -->
                <?php $form = yii\widgets\ActiveForm::begin([
                    'action' => ['/reservation/create', 'id' => $model->id],
                    'method' => 'post',
                    'options' => ['style' => 'display: inline;']
                 ]); ?>
                <button type="submit" class="btn btn-primary btn-sm mt-2"
                     style="background-color: #ffb74d !important; border-color: #ffb74d !important;"
                     title="Réserver <?= $nbPassagersDemande ?> place(s)">
                    🎫 Réserver
                </button>
                <?php yii\widgets\ActiveForm::end(); ?>
            <?php else: ?>
                <!-- Pas assez de places pour la demande (normalement ce cas ne devrait pas apparaître avec notre filtre) -->
                <button class="btn btn-warning btn-sm mt-2" disabled title="Pas assez de places disponibles">
                    ⚠️ <?= $placesRestantes ?> place(s)
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <hr class="my-2">
    
    <div class="text-sm text-secondary">
        <div class="d-flex flex-wrap gap-3 mb-1">
            <span title="Nombre de bagages autorisés" class="mr-4">
                <span class="font-weight-bold">Bagages :</span>
                <?= Html::encode($model->nbbagage) ?> bag. max.
            </span>

            <span class="<?= $placesRestantes == 0 ? 'text-danger font-weight-bold' : ($placesRestantes >= $nbPassagersDemande ? 'text-success' : 'text-warning') ?>" 
                  title="Places restantes">
                <span class="font-weight-bold">Places :</span>
                <?= Html::encode($placesRestantes) ?> disponible(s) sur <?= $model->nbplacedispo ?>
                <?php if ($nbPassagersDemande > 1): ?>
                    <span class="text-muted">(demande : <?= $nbPassagersDemande ?>)</span>
                <?php endif; ?>
            </span>
        </div>

        <div class="d-flex flex-wrap gap-3">
            <span title="Conducteur" class="mr-4">
                <span class="font-weight-bold">Conducteur :</span>
                <?= Html::encode($model->conducteur0->pseudo ?? 'Inconnu') ?>
            </span>

            <span title="Type de véhicule">
                <span class="font-weight-bold">Véhicule :</span>
                <?= Html::encode($model->marqueVehicule->marquev ?? 'N/A') ?> 
                (<?= Html::encode($model->typeVehicule->typev ?? 'Non spécifié') ?>)
            </span>
        </div>
    </div>

    <?php if (isset($model->contraintes) && trim($model->contraintes) !== '') : ?>
        <div class="alert mt-2 p-2 mb-0" role="alert" 
             style="background-color: #e6ffed !important; border-color: #81c784 !important; color: #38761d !important;">
            <span class="font-weight-bold">Contraintes :</span> <?= Html::encode(trim($model->contraintes)) ?>
        </div>
    <?php endif; ?>
</div>