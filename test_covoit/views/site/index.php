<?php
/* @var $this yii\web\View */
/* @var $model app\models\RechercheTrajetForm */

use yii\helpers\Html;

$this->title = 'Accueil - CovoitCar';
?>

<div class="site-index">
    <!-- Section Hero / Bannière principale -->
    <div class="jumbotron jumbotron-fluid hero-banner">
        <div class="container text-center text-white py-5">
            <h1 class="display-4 mb-4">🚗 CovoitCar</h1>
            <p class="lead">Voyagez malin, économisez, partagez !</p>
            <p class="mb-4">La première plateforme de covoiturage entre particuliers</p>
            
            <?= Html::a('🔍 Rechercher un trajet', ['recherche/index'], [
                'class' => 'btn btn-light btn-lg hero-button'
            ]) ?>
        </div>
    </div>

    <!-- Section Statistiques -->
    <div class="container mb-5">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="stat-box p-4">
                    <h2 class="text-primary">500+</h2>
                    <p>Voyages proposés</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box p-4">
                    <h2 class="text-primary">200+</h2>
                    <p>Conducteurs actifs</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box p-4">
                    <h2 class="text-primary">30%</h2>
                    <p>Économie moyenne</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box p-4">
                    <h2 class="text-primary">50+</h2>
                    <p>Villes desservies</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Avantages -->
    <div class="container mb-5">
        <h2 class="text-center mb-4">Pourquoi choisir CovoitCar ?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 shadow-sm advantage-card">
                    <div class="card-body">
                        <div class="display-4 mb-3">💰</div>
                        <h4>Économique</h4>
                        <p>Partagez les frais de route et réduisez vos dépenses de transport jusqu'à 75%</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 shadow-sm advantage-card">
                    <div class="card-body">
                        <div class="display-4 mb-3">🌱</div>
                        <h4>Écologique</h4>
                        <p>Moins de voitures sur la route = moins de CO₂ et un air plus pur pour tous</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center border-0 shadow-sm advantage-card">
                    <div class="card-body">
                        <div class="display-4 mb-3">👥</div>
                        <h4>Convivial</h4>
                        <p>Rencontrez de nouvelles personnes et partagez un moment agréable</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Comment ça marche -->
    <div class="bg-light py-5 how-it-works-section">
        <div class="container">
            <h2 class="text-center mb-4">Comment ça marche ?</h2>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number mb-3">1</div>
                    <h4>Inscrivez-vous</h4>
                    <p>Créez votre compte gratuitement en 2 minutes</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number mb-3">2</div>
                    <h4>Recherchez</h4>
                    <p>Trouvez le trajet qui correspond à vos besoins</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number mb-3">3</div>
                    <h4>Voyagez</h4>
                    <p>Réservez et partez l'esprit tranquille</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Témoignages -->
    <div class="container my-5">
        <h2 class="text-center mb-4">Ce que disent nos utilisateurs</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"Je fais Paris-Lyon toutes les semaines. Avec CovoitCar, j'ai divisé mes frais par 3 !"</p>
                        <footer class="blockquote-footer">Marie, 32 ans</footer>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"Super plateforme, très intuitive. J'ai rencontré des personnes géniales sur la route."</p>
                        <footer class="blockquote-footer">Thomas, 28 ans, conducteur</footer>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"Idéal pour les étudiants comme moi. Je peux rentrer chez mes parents pour presque rien."</p>
                        <footer class="blockquote-footer">Julie, 21 ans</footer>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action final -->
    <div class="container text-center my-5 cta-section">
        <h3 class="mb-4">Prêt à voyager malin ?</h3>
        <?= Html::a('🔍 Commencer la recherche', ['recherche/index'], [
            'class' => 'btn btn-primary btn-lg px-5 cta-button'
        ]) ?>
    </div>
</div>