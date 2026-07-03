<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Reservation;
use app\models\Voyage;
use yii\web\NotFoundHttpException;

class ReservationController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['create', 'mes-reservations', 'cancel'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['post','get'],
                    'cancel' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Crée une nouvelle réservation
     */
    public function actionCreate($id)
{
    // Vérifier si l'utilisateur est connecté
    if (Yii::$app->user->isGuest) {
        return $this->redirect(['/site/login']);
    }

    // Charger le voyage avec toutes les relations nécessaires
    $voyage = Voyage::find()
        ->where(['id' => $id])
        ->with([
            'trajet0',
            'conducteur0',
            'marqueVehicule',
            'typeVehicule'
        ])
        ->one();
    
    if (!$voyage) {
        throw new NotFoundHttpException('Le voyage demandé n\'existe pas.');
    }
    
    // Vérifier que le voyage a des places disponibles
    $placesRestantes = $voyage->getRemainingPlaces();
    if ($placesRestantes <= 0) {
        Yii::$app->session->setFlash('error', 'Ce voyage n\'a plus de places disponibles.');
        return $this->redirect(['/recherche/index']);
    }

    $model = new Reservation();
    $model->voyage = $id;
    $model->voyageur = Yii::$app->user->identity->id;

    if ($model->load(Yii::$app->request->post())) {
        // Vérifier qu'il y a assez de places
        if ($model->nbplaceresa > $placesRestantes) {
            Yii::$app->session->setFlash('error', 
                'Il n\'y a pas assez de places disponibles. Il reste ' . $placesRestantes . ' place(s).');
        } elseif ($model->save()) {
            Yii::$app->session->setFlash('success', '🎫 Réservation effectuée avec succès !');
            return $this->redirect(['mes-reservations']);
        } else {
            Yii::$app->session->setFlash('error', 'Erreur lors de la réservation.');
        }
    }

    return $this->render('create', [
        'model' => $model,
        'voyage' => $voyage,
    ]);
}
    /**
     * Liste les réservations de l'utilisateur connecté
     */
    public function actionMesReservations()
    {
        $reservations = Reservation::find()
            ->where(['voyageur' => Yii::$app->user->identity->id])
            ->with(['voyage0.trajet0', 'voyage0.conducteur0'])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $this->render('mes-reservations', [
            'reservations' => $reservations,
        ]);
    }

    /**
     * Annule une réservation
     */
    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire de la réservation
        if ($model->voyageur != Yii::$app->user->identity->id) {
            throw new NotFoundHttpException('Vous n\'êtes pas autorisé à annuler cette réservation.');
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Réservation annulée avec succès.');
        } else {
            Yii::$app->session->setFlash('error', 'Erreur lors de l\'annulation.');
        }

        return $this->redirect(['mes-reservations']);
    }

    /**
     * Trouve un modèle Reservation par son ID
     */
    protected function findModel($id)
    {
    $model = Reservation::find()
        ->where(['id' => $id])
        ->with([
            'voyage0'
            
        ])
        ->one();
    
    if ($model !== null) {
        return $model;
    }

    throw new NotFoundHttpException('La réservation demandée n\'existe pas.');
}
}