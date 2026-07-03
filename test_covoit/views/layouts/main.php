<?php

use app\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

// Ajout de FontAwesome pour les icônes
$this->registerLinkTag([
    'rel' => 'stylesheet',
    'href' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?> - CovoitCar</title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<div id="ajax-notification" class="alert shadow-sm" style="display:none; position:fixed; top:80px; left:50%; transform:translateX(-50%); width:80%; max-width:600px; z-index:9999; text-align:center;">
    <span id="notification-text"></span>
    <button type="button" class="btn-close" style="float:right;" onclick="$(this).parent().fadeOut()"></button>
</div>

<?php
// On récupère les flashs pour les transmettre au JS
$flashes = Yii::$app->session->getAllFlashes();

if (!empty($flashes)) {
    $jsonFlashes = json_encode($flashes);
    // On utilise un setTimeout pour s'assurer que recherche.js est bien chargé avant l'appel
    $this->registerJs("
        setTimeout(function() {
            if(window.initFlashes) { 
                window.initFlashes($jsonFlashes); 
            }
        }, 200);
    ", \yii\web\View::POS_LOAD);
}
?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<i class="fas fa-car"></i> CovoitCar',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-light bg-carpooling-primary fixed-top',
        ],
    ]);

    $menuItems = [
        ['label' => '<i class="fas fa-home"></i> Accueil', 'url' => ['/site/index'], 'encode' => false],
        ['label' => '<i class="fas fa-search"></i> Recherche', 'url' => ['/recherche/index'], 'encode' => false],
        ['label' => '<i class="fas fa-info-circle"></i> À propos', 'url' => ['/site/about'], 'encode' => false],
        ['label' => '<i class="fas fa-envelope"></i> Contact', 'url' => ['/site/contact'], 'encode' => false],
    ];

    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => '<i class="fas fa-sign-in-alt"></i> Connexion', 'url' => ['/site/login'], 'encode' => false];
        $menuItems[] = ['label' => '<i class="fas fa-user-plus"></i> Inscription', 'url' => ['/site/signup'], 'encode' => false];
    } else {
        $menuItems[] = [
            'label' => '<i class="fas fa-user"></i> ' . Html::encode(Yii::$app->user->identity->pseudo),
            'items' => [
                ['label' => '<i class="fas fa-ticket-alt"></i> Mes réservations', 'url' => ['/reservation/mes-reservations'], 'encode' => false],
                ['label' => '<i class="fas fa-car"></i> Mes voyages', 'url' => ['/voyage/mes-voyages'], 'encode' => false],
                ['label' => '<i class="fas fa-sign-out-alt"></i> Déconnexion', 'url' => ['/site/logout'], 'linkOptions' => ['data-method' => 'post'], 'encode' => false],
            ],
        ];
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto'],
        'items' => $menuItems,
        'encodeLabels' => false,
    ]);

    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0">
    <div class="container mt-4">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>

        <?php // Le widget Alert est commenté pour laisser le bandeau JS gérer l'affichage ?>
        <?php // echo app\widgets\Alert::widget() ?>

        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-1">&copy; <?= date('Y') ?> CovoitCar - Tous droits réservés</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0"><small><?= Yii::powered() ?></small></p>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>