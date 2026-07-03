<?php
use yii\widgets\ListView;
use yii\helpers\Html;

$this->title = 'Résultats';
?>

<h1>Résultats</h1>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemOptions' => ['tag' => false],
    'itemView' => function($model){
        // $model est un instance de app\models\Voyage
        
        // Accès direct aux propriétés pour éviter les variables intermédiaires
        return "<div style='border:1px solid #eee;padding:12px;border-radius:6px;margin-bottom:10px'>
            <strong>{$model->trajet0->depart} → {$model->trajet0->arrivee}</strong><br>
            Départ : {$model->heuredepart} — Conducteur : " . 
                ($model->conducteur0 ? $model->conducteur0->pseudo : 'Anonyme') . "<br>
            Type : " . 
                ($model->typeVehicule ? $model->typeVehicule->typev : 'N/A') . " — Prix (/km) : {$model->tarif} € — Bagages : {$model->nbbagage}<br>
            Places restantes : {$model->getRemainingPlaces()}
        </div>";
    },
    'pager' => ['maxButtonCount' => 7]
]) ?>
