<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Rechercher un trajet';
?>

<!-- Illustration en haut -->
<div class="illustration-covoiturage-header">
    <div class="image-covoit-placeholder"></div>
</div>

<div class="site-index-covoiturage-v2">
    <!-- Formulaire simplifié -->
    <div class="form-container-v2">
        <h2>Trouvez votre covoiturage</h2>
        
        <?php $form = ActiveForm::begin([
            'method' => 'post',
            'action' => ['recherche/index'],
            'options' => [
                'id' => 'search-form',
                'data' => ['ajax-url' => Url::to(['recherche/index'])],
                'class' => 'form-covoiturage'
            ],
        ]); ?>

        <div class="form-row">
            <div class="form-group col-md-6">
                <?= $form->field($model, 'depart')->textInput([
                    'placeholder' => 'Ville de départ',
                    'class' => 'autocomplete form-control',
                    'data-url' => Url::to(['api/autocomplete-ville']),
                ])->label('Départ') ?>
            </div>
            
            <div class="form-group col-md-6">
                <?= $form->field($model, 'arrivee')->textInput([
                    'placeholder' => 'Ville d\'arrivée',
                    'class' => 'autocomplete form-control',
                    'data-url' => Url::to(['api/autocomplete-ville']),
                ])->label('Arrivée') ?>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group col-md-6">
                <?= $form->field($model, 'nbPassagers')->input('number', [
                    'min' => 1,
                    'value' => 1,
                    'placeholder' => 'Nombre de passagers',
                    'class' => 'form-control'
                ])->label('Nombre de passagers') ?>
            </div>
            
            <div class="form-group col-md-6">
                <?= $form->field($model, 'nbBagages')->input('number', [
                    'min' => 0,
                    'value' => 0,
                    'placeholder' => 'Nombre de bagages',
                    'class' => 'form-control'
                ])->label('Nombre de bagages') ?>
            </div>
            
            
        </div>

        <div class="form-row text-center">
            <div class="form-group col-12">
                <button type="submit" class="btn btn-primary btn-lg btn-block" id="search-btn">
                    🔍 Rechercher des voyages
                </button>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
    
    <!-- Conteneur résultats -->
    <div id="search-results-container" class="mt-5">
        <?php if (Yii::$app->request->isPost && !Yii::$app->request->isAjax): ?>
            <?php if (isset($voyages)): ?>
                <?= $this->render('_voyage_results', [
                    'voyages' => $voyages,
                    'trajet' => $trajet ?? null,
                    'nbPassagersDemande' => $model->nbPassagers ?? 1,
                    'nbBagagesDemande' => $model->nbBagages ?? 0,
                ]) ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

