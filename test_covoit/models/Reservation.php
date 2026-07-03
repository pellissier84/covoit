<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Ceci est la classe de modèle Active Record pour la table "fredouil.reservation".
 *
 * @property int $id
 * @property int $voyage         // Clé étrangère vers Voyage.id
 * @property int $voyageur       // Clé étrangère vers Internaute.id
 * @property int $nbplaceresa    // Nombre de places réservées
 * 
 * 
 * @property Voyage $voyage0      // <-- Ceci est l'OBJET RELATION (object)
 * @property Internaute $internaute0 // Optionnel: pour accéder à l'objet Internaute 
 */
class Reservation extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        // Définir les règles de validation pour les colonnes de Réservation
        return [
            [['voyage', 'voyageur', 'nbplaceresa'], 'required'],
            [['voyage', 'voyageur', 'nbplaceresa'], 'integer'],
            ['nbplaceresa', 'integer', 'min' => 1, 'max' => 10],
             
        ];
    }
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'voyage' => 'Voyage',
            'voyageur' => 'Voyageur',
            'nbplaceresa' => 'Nombre de places réservées',
        ];
    }

    // --- 🔗 Relations ---
    
    /**
     * Relation : Reservation (0..*) appartient à (1) Voyage
     */
    public function getVoyage0()
    {
        // Clé Primaire distante (Voyage.id) => Clé Étrangère locale (Reservation.voyage)
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    /**
     * Relation : Reservation (0..*) appartient à (1) Internaute (Voyageur)
     */
    public function getInternaute0()
    {
        // Clé Primaire distante (Internaute.id) => Clé Étrangère locale (Reservation.voyageur)
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    // --- 🔍 Méthodes de Recherche ---

    /**
     * Méthode du diagramme : getReservationsByVoyageId(idVoyage):Reservation[]
     * @param int $idVoyage La PK du voyage.
     * @return Reservation[]
     */
    public static function getReservationsByVoyageId(int $idVoyage): array
    {
        // Utilise la colonne réelle 'voyage' dans la condition where
        return self::find()->where(['voyage' => $idVoyage])->all();
    }

    // --- 🧮 Méthode de Calcul ---
    
    /**
     * Méthode du diagramme : calculerCoutReservation():float
     * Calcule le coût total de cette réservation.
     * @return float
     */
    public function calculerCoutReservation(): float
        
            // Coût = Nombre de places réservées * Tarif par place
            // Le tarif par place est calculé via le Voyage : tarif au km * distance du trajet
            
            // Tarif unitaire (prix d'une place) = (Voyage.tarif * Trajet.distance) / Voyage.nbplacedispo
            
    {
       if (!$this->voyage || !$this->voyage0) {
            return 0.0;
        } 
                
        return $this->nbplaceresa * $this->voyage0->calculerCoutParPassager();
    }
    public function getConducteur()
    {
        return $this->voyage0 ? $this->voyage0->conducteur0 : null;
    }
    
    /**
     * Méthode pratique : obtenir le trajet du voyage
     */
    public function getTrajet()
    {
        return $this->voyage0 ? $this->voyage0->trajet0 : null;
    }
}