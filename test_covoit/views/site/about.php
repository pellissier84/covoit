<?php

/** @var yii\web\views $this */
use yii\helpers\Html;

$this->title = 'À propos de CovoitCar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about">
    <!-- En-tête -->
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
            <h1 class="display-4"><?= Html::encode($this->title) ?></h1>
            <p class="lead">Notre mission : rendre le covoiturage simple, sûr et accessible à tous</p>
        </div>
    </div>

    <div class="container">
        <!-- Notre Histoire -->
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="mb-4">📖 Notre Histoire</h2>
                <p>
                    CovoitCar a été fondé en 2024 par une équipe de passionnés de mobilité durable. 
                    Face au constat que des millions de voitures circulent chaque jour avec un seul 
                    occupant, nous avons décidé d'agir.
                </p>
                <p>
                    Notre objectif est simple : optimiser les déplacements en voiture en permettant 
                    aux conducteurs de partager leurs trajets avec des passagers allant dans la même 
                    direction.
                </p>
                <p>
                    Aujourd'hui, CovoitCar connecte des milliers d'utilisateurs à travers la France, 
                    contribuant chaque jour à réduire l'empreinte carbone du transport individuel.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">🚀 En chiffres</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">✅ <strong>100% gratuit</strong> pour les passagers</li>
                            <li class="mb-2">⭐ <strong>4.8/5</strong> satisfaction utilisateurs</li>
                            <li class="mb-2">🌱 <strong>500 tonnes</strong> de CO₂ économisées</li>
                            <li class="mb-2">👥 <strong>10 000+</strong> membres actifs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nos Valeurs -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="mb-4">💚 Nos Valeurs</h2>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="display-4 mb-3">🤝</div>
                        <h5>Partage</h5>
                        <p>Nous croyons en la puissance du partage pour créer du lien social</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="display-4 mb-3">🌍</div>
                        <h5>Écologie</h5>
                        <p>Chaque trajet partagé est un geste pour notre planète</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="display-4 mb-3">🔒</div>
                        <h5>Sécurité</h5>
                        <p>La sécurité de nos membres est notre priorité absolue</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="display-4 mb-3">🚀</div>
                        <h5>Innovation</h5>
                        <p>Nous améliorons continuellement notre plateforme</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide d'utilisation -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="mb-4">📋 Comment utiliser CovoitCar ?</h2>
                
                <div class="accordion" id="accordionGuide">
                    <!-- Pour les Passagers -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseOne" aria-expanded="true">
                                👤 Guide du Passager
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" 
                             aria-labelledby="headingOne" data-bs-parent="#accordionGuide">
                            <div class="accordion-body">
                                <ol>
                                    <li class="mb-2"><strong>Créez votre compte</strong> gratuitement</li>
                                    <li class="mb-2"><strong>Recherchez un trajet</strong> avec le formulaire sur la page d'accueil</li>
                                    <li class="mb-2"><strong>Filtrez les résultats</strong> par prix, heure, contraintes</li>
                                    <li class="mb-2"><strong>Sélectionnez un voyage</strong> qui vous convient</li>
                                    <li class="mb-2"><strong>Réservez vos places</strong> (vous devez être connecté)</li>
                                    <li><strong>Contactez le conducteur</strong> via la messagerie pour les derniers détails</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pour les Conducteurs -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseTwo">
                                🚗 Guide du Conducteur
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" 
                             aria-labelledby="headingTwo" data-bs-parent="#accordionGuide">
                            <div class="accordion-body">
                                <ol>
                                    <li class="mb-2"><strong>Complétez votre profil</strong> avec votre permis de conduire</li>
                                    <li class="mb-2"><strong>Proposez un voyage</strong> depuis votre profil ou via le menu</li>
                                    <li class="mb-2"><strong>Définissez vos conditions</strong> : prix, bagages, contraintes</li>
                                    <li class="mb-2"><strong>Validez les réservations</strong> des passagers</li>
                                    <li class="mb-2"><strong>Communiquez</strong> avec vos passagers avant le départ</li>
                                    <li><strong>Partagez le trajet</strong> et économisez sur vos frais !</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="mb-4">❓ Questions Fréquentes</h2>
                
                <div class="accordion" id="accordionFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseFaq1">
                                Est-ce gratuit ?
                            </button>
                        </h2>
                        <div id="collapseFaq1" class="accordion-collapse collapse" 
                             aria-labelledby="faq1" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Oui ! L'inscription et l'utilisation de la plateforme sont totalement gratuites 
                                pour les passagers. Les conducteurs ne paient que 10% de commission sur chaque 
                                trajet (dans la version premium).
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseFaq2">
                                Comment sont vérifiés les utilisateurs ?
                            </button>
                        </h2>
                        <div id="collapseFaq2" class="accordion-collapse collapse" 
                             aria-labelledby="faq2" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Tous les conducteurs doivent fournir un numéro de permis valide. 
                                Nous vérifions également les adresses email et encourageons les avis 
                                entre utilisateurs pour garantir une communauté de confiance.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseFaq3">
                                Puis-je annuler une réservation ?
                            </button>
                        </h2>
                        <div id="collapseFaq3" class="accordion-collapse collapse" 
                             aria-labelledby="faq3" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Oui, vous pouvez annuler une réservation jusqu'à 24 heures avant le départ 
                                sans frais. Passé ce délai, des frais d'annulation peuvent s'appliquer.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact et équipe -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">📞 Besoin d'aide ?</h5>
                        <p>Notre équipe support est disponible pour répondre à vos questions :</p>
                        <ul>
                            <li><strong>Email :</strong> support@covoitcar.fr</li>
                            <li><strong>Téléphone :</strong> 01 23 45 67 89</li>
                            <li><strong>Horaires :</strong> Lundi au vendredi, 9h-18h</li>
                        </ul>
                        <?= Html::a('Contactez-nous', ['site/contact'], [
                            'class' => 'btn btn-primary'
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">👨‍💻 L'équipe</h5>
                        <p>CovoitCar est développé et maintenu par une équipe passionnée :</p>
                        <ul>
                            <li>Paul - Développeur principal</li>
                            <li>Sophie - Designer UX/UI</li>
                            <li>Marc - Responsable communauté</li>
                            <li>Léa - Support client</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        
    </div>
</div>