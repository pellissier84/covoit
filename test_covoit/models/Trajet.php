<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Ceci est la classe de modèle Active Record pour la table "fredouil.trajet".
 *
 * @property int $id
 * @property string $depart
 * @property string $arrivee
 * @property float $distance // Supposée être en kilomètres
 *
 * @property Voyage[] $voyages La relation pour récupérer les Voyages
 */
class Trajet extends ActiveRecord
{
    // --- Constantes de la Logique Métier ---
    const TEMPS_PAR_KM_MIN = 1; // Basé sur 60 km/h
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fredouil.trajet';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['depart', 'arrivee', 'distance'], 'required'],
            [['distance'], 'number'],
            [['depart', 'arrivee'], 'string', 'max' => 255],
        ];
    }
    
    // --- Relations ---

    /**
     * Un Trajet (1) peut concerner plusieurs Voyages (0..*).
     */
    public function getVoyages()
    {
        // Le champ de liaison dans la table Voyage est 'trajet'
        return $this->hasMany(Voyage::class, ['trajet' => 'id']);
    }

    // --- Méthodes Métier ---

    /**
     * Méthode du diagramme : getTrajet(vDepart, vArrivee): Trajet
     * Recherche un trajet par ses villes de départ et d'arrivée.
     * @param string $vDepart
     * @param string $vArrivee
     * @return Trajet|null
     */
    public static function getTrajet(string $vDepart, string $vArrivee): ?Trajet
    {
        return static::findOne(['depart' => $vDepart, 'arrivee' => $vArrivee]);
    }

    /**
     * Méthode du diagramme : calculerCoutTotal():float
     * Retourne la distance du trajet (la base de coût) puisque le tarif au km est dans le modèle Voyage.
     * @return float La distance en kilomètres.
     */
    public function calculerCoutTotal(): float
    {
        return $this->distance;
    }

    /**
     * Calcule le temps total estimé du trajet en minutes.
     * @return int La durée en minutes.
     */
    public function calculerTempsTotal(): int
    {
        return (int) round($this->distance * self::TEMPS_PAR_KM_MIN);
    }
    
    /**
     * Méthode du diagramme : calculerTempsTotalAvecCorrespondances():float
     * Pour un trajet simple, retourne la durée.
     * @return float La durée en minutes.
     */
    public function calculerTempsTotalAvecCorrespondances(): float
    {
        return (float) $this->calculerTempsTotal();
    }
    
    /**
     * Méthode du diagramme : trouverCorrespondances():Trajet[]
     * La logique de recherche complexe est déléguée à Voyage::findCorrespondances().
     * @return Trajet[]
     */
    public function trouverCorrespondances(): array
    {
        return [];
    }
}