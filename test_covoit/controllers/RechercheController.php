<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\RechercheTrajetForm;
use app\models\Trajet;
use app\models\Voyage;
use app\models\Reservation;

class RechercheController extends Controller
{
    public function actionIndex()
    {
        $model = new RechercheTrajetForm();
        
        // Si c'est une requête Ajax
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            
            $model->load(Yii::$app->request->post());
            
            if (!$model->validate()) {
                // Retourne un message d'erreur pour le bandeau du layout
                return [
                    'success' => false, 
                    'message' => 'Veuillez remplir tous les champs correctement'
                ];
            }
            
            // 1. Utiliser getTrajet
            $trajet = Trajet::getTrajet($model->depart, $model->arrivee);
            
            if (!$trajet) {
                // Notification spécifique : aucun trajet trouvé
                return [
                    'success' => false, 
                    'message' => 'Aucun trajet trouvé entre ' . $model->depart . ' et ' . $model->arrivee
                ];
            }
            
            $voyagesFiltres = [];
            
            // 2. Récupérer les voyages pour ce trajet
            $voyages = Voyage::find()->where(['trajet' => $trajet->id])->all();
            
            foreach ($voyages as $voyage) {
                // FILTRE 1: Bagages
                if ($model->nbBagages > 0 && $voyage->nbbagage < $model->nbBagages) {
                    continue; // Skip si pas assez de bagages
                }
                
                // --- BLOC DE LOGIQUE MÉTIER : CALCUL ET RÈGLES D'AFFICHAGE ---
                
                // 3. Calcul des places réservées via la méthode du modèle
                $reservations = Reservation::getReservationsByVoyageId($voyage->id);
                $placesReservees = 0;
                foreach ($reservations as $reservation) {
                    $placesReservees += $reservation->nbplaceresa;
                }
                
                $placesRestantes = $voyage->nbplacedispo - $placesReservees;
                $offreTotale = $voyage->nbplacedispo; // Nombre de places initialement proposées

                /**
                 * RÈGLES D'AFFICHAGE DEMANDÉES :
                 * 1. Si demande > offre totale (capacité du véhicule) -> NE PAS AFFICHER ❌
                 * 2. Si voyage COMPLET ET offre totale >= demande -> AFFICHER ✅
                 * 3. Si places disponibles >= demande -> AFFICHER ✅
                 * 4. Si 0 < places disponibles < demande -> NE PAS AFFICHER ❌
                 */

                if ($model->nbPassagers > $offreTotale) {
                    // Cas 1 : La demande dépasse la capacité même à vide
                    continue; 
                }

                if ($placesRestantes == 0) {
                    // Cas 2 : Voyage complet, mais la capacité totale était suffisante pour la demande
                    $estComplet = true;
                } elseif ($placesRestantes >= $model->nbPassagers) {
                    // Cas 3 : Il reste assez de places disponibles pour la demande
                    $estComplet = false;
                } else {
                    // Cas 4 : Il reste des places mais pas assez pour la demande
                    continue;
                }
                
                // Si on arrive ici, le voyage est ajouté aux résultats
                $voyagesFiltres[] = [
                    'voyage' => $voyage,
                    'places_restantes' => $placesRestantes,
                    'est_complet' => $estComplet,
                    'conducteur' => $voyage->conducteur0 ? $voyage->conducteur0->pseudo : 'Inconnu',
                    'heure_depart' => $voyage->heuredepart . 'h00',
                    'cout_total' => $voyage->tarif * $trajet->distance,
                ];
                
                // --- FIN DU BLOC DE LOGIQUE MÉTIER ---
            }
            
            // Générer le HTML de la vue uniquement
            $html = $this->renderAjax('_voyage_results', [
                'voyages' => $voyagesFiltres,
                'trajet' => $trajet,
                'nbPassagersDemande' => $model->nbPassagers,
                'nbBagagesDemande' => $model->nbBagages,
            ]);
            
            // Message personnalisé pour le bandeau du layout
            $message = count($voyagesFiltres) > 0 
                ? 'Recherche terminée : ' . count($voyagesFiltres) . ' voyage(s) trouvé(s)' 
                : 'Aucun voyage ne correspond à vos critères de recherche';
            
            return [
                'success' => true,
                'message' => $message,
                'html' => $html
            ];
        }
        
        // Requête normale (première visite ou POST non-Ajax)
        return $this->render('index', ['model' => $model]);
    }
}