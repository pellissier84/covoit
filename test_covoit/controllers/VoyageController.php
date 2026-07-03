<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Voyage;
use app\models\Trajet;
use app\models\TypeVehicule;
use app\models\MarqueVehicule;
use yii\web\NotFoundHttpException;

class VoyageController extends Controller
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
                    'actions' => ['mes-voyages', 'delete'], 
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => ['create'],
                    'allow' => true,
                    'roles' => ['@'],
                    
                ],
            ],
        ],
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'delete' => ['post'],
            ],
        ],
    ];
}

    /**
     * Affiche le formulaire pour proposer un nouveau voyage
    */
    public function actionCreate()
    {
        $user = Yii::$app->user->identity;

        // VÉRIFICATION MANUELLE DU PERMIS
        if (empty($user->permis)) {
            Yii::$app->session->setFlash('error', "Vous n'avez pas de permis, vous ne pouvez pas proposer de voyage.");
            return $this->goHome(); // Redirige vers l'accueil
        }       

        $model = new Voyage();
        $model->conducteur = $user->id;
    
        
        if ($model->load(Yii::$app->request->post())) {
            // Validation et sauvegarde
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Votre voyage a été publié avec succès !');
                return $this->redirect(['mes-voyages']);
            } else {
                
                //On récupère la liste des erreurs (une par champ)
                $errors = $model->getFirstErrors();
        
                //  On prend la toute première erreur du tableau
                $errorMessage = reset($errors);
        
                //  Si jamais il n'y a pas d'erreur de validation (rare, mais possible ex: erreur DB)
                if (empty($errorMessage)) {
                    $errorMessage = "Une erreur est survenue lors de la publication du voyage.";
        }

        // 4. On l'envoie au bandeau
        Yii::$app->session->setFlash('error', 'Échec : ' . $errorMessage);
            }
        }

        // Récupérer les listes pour les dropdowns
        $trajets = Trajet::find()
            ->where('depart != arrivee') 
            ->orderBy(['depart' => SORT_ASC, 'arrivee' => SORT_ASC]) // Optionnel : pour trier alphabétiquement
            ->all();
        $typesVehicule = TypeVehicule::find()->all();
        $marquesVehicule = MarqueVehicule::find()->all();

        return $this->render('create', [
            'model' => $model,
            'trajets' => $trajets,
            'typesVehicule' => $typesVehicule,
            'marquesVehicule' => $marquesVehicule,
        ]);
    }

    /**
     * Liste les voyages proposés par l'utilisateur connecté
     */
    public function actionMesVoyages()
    {
        $voyages = Voyage::find()
            ->where(['conducteur' => Yii::$app->user->identity->id])
            ->with(['trajet0', 'typeVehicule', 'marqueVehicule'])
            ->orderBy(['heuredepart' => SORT_DESC])
            ->all();

        return $this->render('mes-voyages', [
            'voyages' => $voyages,
        ]);
    }

    /**
     * Met à jour un voyage existant
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire du voyage
        if ($model->conducteur != Yii::$app->user->identity->id) {
            throw new NotFoundHttpException('Vous n\'êtes pas autorisé à modifier ce voyage.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Voyage mis à jour avec succès.');
            return $this->redirect(['mes-voyages']);
        }

        // Récupérer les listes pour les dropdowns
        $trajets = Trajet::find()
            ->where('depart != arrivee')
            ->orderBy(['depart' => SORT_ASC])
            ->all();
        $typesVehicule = TypeVehicule::find()->all();
        $marquesVehicule = MarqueVehicule::find()->all();

        return $this->render('update', [
            'model' => $model,
            'trajets' => $trajets,
            'typesVehicule' => $typesVehicule,
            'marquesVehicule' => $marquesVehicule,
        ]);
    }

    /**
     * Supprime un voyage
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire du voyage
        if ($model->conducteur != Yii::$app->user->identity->id) {
            throw new NotFoundHttpException('Vous n\'êtes pas autorisé à supprimer ce voyage.');
        }
        // 2. Vérifier s'il existe des réservations actives
        // On utilise la relation getReservations() définie dans votre modèle Voyage
        if ($model->getReservations()->count() > 0) {
            Yii::$app->session->setFlash('error', 'Impossible de supprimer ce voyage : des réservations sont déjà actives.');
            return $this->redirect(['mes-voyages']);
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Voyage supprimé avec succès.');
        } else {
            Yii::$app->session->setFlash('error', 'Erreur lors de la suppression du voyage.');
        }

        return $this->redirect(['mes-voyages']);
    }

    /**
     * Trouve un modèle Voyage par son ID
     */
    protected function findModel($id)
    {
        if (($model = Voyage::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Le voyage demandé n\'existe pas.');
    }
}