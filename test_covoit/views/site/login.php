<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Connexion';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php
// On enregistre un script JS qui s'exécutera au chargement de cette page précise
$this->registerJs(
    "if(window.notify) { 
        window.notify('Bienvenue ! Connectez vous a votre compte 📝', 'info'); 
    }", 
    \yii\web\View::POS_READY
);
?>
<div class="site-login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <h1 class="text-center mb-4">🔐 Connexion</h1>
                        <p class="text-center mb-4">Connectez-vous à votre compte CovoitCar</p>

                        <?php $form = ActiveForm::begin([
                            'id' => 'login-form',
                        ]); ?>

                        <?= $form->field($model, 'username')->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Votre pseudo'
                        ]) ?>

                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Votre mot de passe'
                        ]) ?>

                        <?= $form->field($model, 'rememberMe')->checkbox([
                            'template' => "<div class=\"custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                        ]) ?>

                        <div class="form-group">
                            <div class="d-grid gap-2">
                                <?= Html::submitButton('Se connecter', [
                                    'class' => 'btn btn-primary btn-lg',
                                    'name' => 'login-button'
                                ]) ?>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p>Pas encore de compte ? <?= Html::a('Inscrivez-vous ici', ['site/signup']) ?></p>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

                <div class="card mt-4 border-0 bg-light">
                    <div class="card-body text-center">
                        <p class="mb-0">
                            Compte de démonstration :<br>
                            <strong>admin / admin</strong> ou <strong>demo / demo</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>