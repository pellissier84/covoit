<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\SignupForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
                'view' => 'error',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    //public function actionIndex()
    //{
    //    $form = new \app\models\RechercheTrajetForm();

    //    return $this->render('index', [
    //        'form' => $form,
    //    ]);
    //}
    public function actionIndex()
    {
        $model = new \app\models\RechercheTrajetForm();
    
        // Statistiques pour la page d'accueil
        $stats = [
            'voyages' => \app\models\Voyage::find()->count(),
            'conducteurs' => \app\models\Internaute::find()->count(),
            'trajets' => \app\models\Trajet::find()->count(),
            'economie' => '30%', // Exemple
            'villes' => \app\models\Trajet::find()->select('depart')->distinct()->count(),
        ];

        return $this->render('index', [
            'model' => $model,
            'stats' => $stats,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()))  {
           if ($model->login()) {
            Yii::$app->session->setFlash('success', 'Connexion réussie ! Bienvenue ' . Yii::$app->user->identity->pseudo . ' !'); 
            return $this->goBack();
        } else {
            // AJOUT : Si le login échoue (pseudo inconnu ou mauvais mot de passe)
            Yii::$app->session->setFlash('error', 'Identifiants incorrects : ce compte n’existe pas ou le mot de passe est faux.');
        }
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        $username = Yii::$app->user->identity->pseudo ?? '';
        Yii::$app->user->logout();
        Yii::$app->session->setFlash('success', 'Déconnexion réussie. À bientôt ' . $username . ' !');
        
        return $this->goHome();
    }

     /**
     * Action d'inscription
     *
     * @return Response|string
     */
    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->signup()) {
                // Message de succès
                Yii::$app->session->setFlash('success', 'Inscription réussie ! Bienvenue ' . $model->pseudo . ' !');
                return $this->goHome();
            } else {
               // AJOUT : Message d'erreur pour le bandeau si l'inscription échoue
            // On peut même lister la première erreur rencontrée pour être précis
            $firstError = current($model->getFirstErrors()); 
            Yii::$app->session->setFlash('error', 'Échec : ' . ($firstError ?: 'Veuillez vérifier les champs.'));
            }
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    public function actionCheckPseudo($pseudo)
{
    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    // On cherche si un internaute possède déjà ce pseudo
    $exists = \app\models\Internaute::find()
        ->where(['pseudo' => $pseudo])
        ->exists();

    if ($exists) {
        return ['success' => false, 'message' => 'Ce pseudo est déjà utilisé.'];
    }
    return ['success' => true];
}
    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }
    



    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
