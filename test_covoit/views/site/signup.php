<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Inscription - CovoitCar';
$this->params['breadcrumbs'][] = $this->title;

// --- SCRIPTS JAVASCRIPT ---

// 1. Message de bienvenue
$this->registerJs(
    "if(window.notify) { 
        window.notify('Bienvenue ! Créez votre compte en quelques secondes 📝', 'info'); 
    }", 
    \yii\web\View::POS_READY
);

// 2. Gestion des erreurs de validation globale (pour le bandeau)
$this->registerJs("
    $('#signup-form').on('afterValidate', function (event, messages, errorAttributes) {
        if (errorAttributes.length > 0) {
            // On cherche le premier message d'erreur précis renvoyé par Yii
            for (var inputId in messages) {
                if (messages[inputId].length > 0) {
                    var errorMsg = messages[inputId][0];
                    if(window.notify) {
                        window.notify('⚠️ ' + errorMsg, 'error');
                    }
                    break; // Stop après le premier message
                }
            }
        }
    });
", \yii\web\View::POS_READY);

// 3. Vérification AJAX du pseudo en temps réel
$checkUrl = Url::to(['site/check-pseudo']);

$this->registerJs("
    window.initPseudoChecker('#signupform-pseudo', '$checkUrl');
", \yii\web\View::POS_READY);
?>
    

<div class="site-signup">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <h1 class="text-center mb-4">📝 Inscription</h1>
                        <p class="text-center mb-4">Créez votre compte CovoitCar en quelques minutes</p>

                        <?php 
                        // UTILISATION DE BOOTSTRAP 5 ACTIVEFORM
                        $form = ActiveForm::begin([
                            'id' => 'signup-form',
                            'enableClientValidation' => true,
                            'enableAjaxValidation' => false,
                            'validateOnBlur' => false,  
                            'validateOnChange' => false, 
                        ]); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'pseudo')->textInput([
                                    'autofocus' => true,
                                    'placeholder' => 'Ex: john_doe'
                                ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'mail')->textInput([
                                    'placeholder' => 'exemple@email.com'
                                ]) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'nom')->textInput([
                                    'placeholder' => 'Votre nom'
                                ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'prenom')->textInput([
                                    'placeholder' => 'Votre prénom'
                                ]) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'pass')->passwordInput([
                                    'placeholder' => 'Minimum 6 caractères'
                                ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'password_repeat')->passwordInput([
                                    'placeholder' => 'Répétez le mot de passe'
                                ]) ?>
                            </div>
                        </div>

                        <?= $form->field($model, 'permis')->textInput([
                            'placeholder' => 'Optionnel - Ex: 123456789AB'
                        ])->hint('Indiquez votre numéro de permis si vous souhaitez conduire') ?>

                        <?= $form->field($model, 'photoFile')->fileInput()->hint('Formats: PNG, JPG, JPEG, GIF') ?>

                        <div class="form-group mt-4">
                            <?= Html::submitButton('S\'inscrire gratuitement', [
                                'class' => 'btn btn-primary btn-lg w-100',
                                'name' => 'signup-button'
                            ]) ?>
                        </div>

                        <div class="text-center mt-4">
                            <p>Déjà un compte ? <?= Html::a('Connectez-vous ici', ['site/login']) ?></p>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

                <div class="card mt-4 border-0 bg-light">
                    <div class="card-body text-center">
                        <h5 class="card-title">Pourquoi s'inscrire ?</h5>
                        <ul class="list-unstyled mb-0">
                            <li>✅ Réservez des trajets en un clic</li>
                            <li>✅ Proposez vos propres voyages</li>
                            <li>✅ Gérez vos réservations facilement</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>