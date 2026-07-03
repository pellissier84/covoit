<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Trajet;

class ApiController extends Controller
{
    public function actionAutocompleteVille($term)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (strlen($term) < 2) {
            return [];
        }
        
        // Rechercher dans les villes de départ
        $departs = Trajet::find()
            ->select(['depart as ville'])
            ->where(['like', 'LOWER(depart)', strtolower($term)])
            ->distinct()
            ->limit(10)
            ->column();
        
        // Rechercher dans les villes d'arrivée
        $arrivees = Trajet::find()
            ->select(['arrivee as ville'])
            ->where(['like', 'LOWER(arrivee)', strtolower($term)])
            ->distinct()
            ->limit(10)
            ->column();
        
        // Fusionner et trier
        $villes = array_unique(array_merge($departs, $arrivees));
        sort($villes);
        
        return array_slice($villes, 0, 15);
    }
}