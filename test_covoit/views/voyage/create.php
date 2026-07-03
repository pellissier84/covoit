<?php

/** @var yii\web\View $this */
/** @var app\models\Voyage $model */
/** @var app\models\Trajet[] $trajets */
/** @var app\models\TypeVehicule[] $typesVehicule */
/** @var app\models\MarqueVehicule[] $marquesVehicule */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Proposer un voyage';
$this->params['breadcrumbs'][] = $this->title;

// ---  Script pour envoyer les erreurs de validation dans le bandeau ---
$this->registerJs("
    $('#voyage-form').on('afterValidate', function (event, messages, errorAttributes) {
        // S'il y a des erreurs dans le formulaire
        if (errorAttributes.length > 0) {
            // On récupère le tout premier message d'erreur de la liste
            var firstError = messages[errorAttributes[0]][0];
            
            // On l'affiche dans le bandeau rouge
            if(window.notify) {
                window.notify(' Correction requise : ' + firstError, 'error');
            }
        }
    });
", \yii\web\View::POS_READY);
?>


<div class="voyage-create">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h2 class="mb-0"> Proposer un nouveau voyage</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted mb-4">
                            Remplissez ce formulaire pour proposer un voyage de covoiturage. 
                            Tous les champs sont obligatoires sauf indication contraire.
                        </p>

                        <?php $form = ActiveForm::begin([
                            'id' => 'voyage-form',
                            'action' => ['voyage/create'], // Déclaration explicite
                            'method' => 'post',
                            'enableClientValidation' => false, // ← DÉSACTIVE validation Yii client
                            'options' => [
                                'novalidate' => 'novalidate', // ← DÉSACTIVE validation HTML5
                            ],
                        ]); ?>

                        <!-- Champ caché pour conducteur -->
                        <?= $form->field($model, 'conducteur')->hiddenInput(['value' => Yii::$app->user->identity->id])->label(false) ?>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'trajet')->dropDownList(
                                    ArrayHelper::map($trajets, 'id', function($trajet) {
                                        return $trajet->depart . ' → ' . $trajet->arrivee . ' (' . $trajet->distance . ' km)';
                                    }),
                                    ['prompt' => 'Sélectionnez un trajet', 'class' => 'form-control']
                                ) ?>
                            </div>
                            
                            <div class="col-md-6">
                                <?= $form->field($model, 'heuredepart')->textInput([
                                    'type' => 'number',
                                    'min' => 0,
                                    'max' => 23,
                                    'placeholder' => 'Ex: 14 pour 14h00'
                                ])->hint('Heure de départ (0-23)') ?>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <?= $form->field($model, 'idtypev')->dropDownList(
                                    ArrayHelper::map($typesVehicule, 'id', 'typev'),
                                    ['prompt' => 'Sélectionnez un type de véhicule', 'class' => 'form-control']
                                ) ?>
                            </div>
                            
                            <div class="col-md-6">
                                <?= $form->field($model, 'idmarquev')->dropDownList(
                                    ArrayHelper::map($marquesVehicule, 'id', 'marquev'),
                                    ['prompt' => 'Sélectionnez une marque', 'class' => 'form-control']
                                ) ?>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <?= $form->field($model, 'tarif')->textInput([
                                    'type' => 'number',
                                    'step' => '0.01',
                                    'min' => '0',
                                    'placeholder' => 'Ex: 0.15'
                                ])->hint('Tarif au kilomètre (€/km)') ?>
                            </div>
                            
                            <div class="col-md-6">
                                <?= $form->field($model, 'nbplacedispo')->textInput([
                                    'type' => 'number',
                                    'min' => 1,
                                    'max' => 8,
                                    'placeholder' => 'Ex: 3'
                                ])->hint('Nombre de places disponibles (1-8)') ?>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <?= $form->field($model, 'nbbagage')->textInput([
                                    'type' => 'number',
                                    'min' => 0,
                                    'max' => 10,
                                    'placeholder' => 'Ex: 2'
                                ])->hint('Nombre de bagages autorisés (0-10)') ?>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <?= $form->field($model, 'contraintes')->textarea([
                                    'rows' => 3,
                                    'placeholder' => 'Ex: Non-fumeur, animaux acceptés, pas de musique forte...'
                                ])->hint('Contraintes spécifiques (optionnel)') ?>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <?= Html::submitButton(' Publier ce voyage', [
                                'class' => 'btn btn-success btn-lg w-100',
                                'name' => 'publish-button',
                                'type' => 'submit'
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>