<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <?php if ($exception instanceof \yii\web\ForbiddenHttpException): ?>
                    <!-- Message personnalisé pour accès refusé -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-warning text-dark">
                            <h1 class="mb-0">🚫 Accès refusé</h1>
                        </div>
                        <div class="card-body p-5 text-center">
                            
                            <?php if (strpos($exception->getMessage(), 'Permis de conduire') !== false): ?>
                                <!-- Message spécifique pour absence de permis -->
                                <div class="display-4 mb-4">🚗</div>
                                <h2 class="mb-4">Permis de conduire requis</h2>
                                
                                <div class="alert alert-info mb-4">
                                    <?= nl2br($exception->getMessage()) ?>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-block">
                                    <?= Html::a('🪪 Compléter mon profil', ['/site/profile'], [
                                        'class' => 'btn btn-primary btn-lg me-2'
                                    ]) ?>
                                    <?= Html::a('🏠 Retour à l\'accueil', ['/site/index'], [
                                        'class' => 'btn btn-outline-secondary btn-lg'
                                    ]) ?>
                                </div>
                                
                            <?php else: ?>
                                <!-- Autres erreurs 403 -->
                                <div class="display-4 mb-4">🔒</div>
                                <h2 class="mb-4">Accès interdit</h2>
                                
                                <div class="alert alert-danger mb-4">
                                    <?= nl2br(Html::encode($exception->getMessage())) ?>
                                </div>
                                
                                <?= Html::a('🏠 Retour à l\'accueil', ['/site/index'], [
                                    'class' => 'btn btn-primary btn-lg'
                                ]) ?>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Erreurs générales -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-danger text-white">
                            <h1 class="mb-0">⚠️ Erreur</h1>
                        </div>
                        <div class="card-body p-5">
                            <h2 class="mb-4"><?= Html::encode($this->title) ?></h2>
                            
                            <div class="alert alert-danger">
                                <?= nl2br(Html::encode($message)) ?>
                            </div>
                            
                            <p>
                                Une erreur s'est produite pendant que le serveur traitait votre requête.
                                Si vous pensez qu'il s'agit d'une erreur de serveur, veuillez contacter l'administrateur.
                            </p>
                            
                            <?= Html::a('🏠 Retour à l\'accueil', ['/site/index'], [
                                'class' => 'btn btn-primary'
                            ]) ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>