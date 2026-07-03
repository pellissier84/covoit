<?php
namespace app\models;

use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.voyage';
    }
    
    public function rules()
    {
        return [
            [['conducteur', 'trajet', 'idtypev', 'idmarquev', 'nbplacedispo', 'nbbagage', 'tarif', 'heuredepart'], 'required'],
            [['conducteur', 'trajet', 'idtypev', 'idmarquev', 'nbplacedispo', 'nbbagage'], 'integer'],
            ['tarif', 'number', 'min' => 0],
            ['heuredepart', 'integer', 'min' => 0, 'max' => 23],
            [['contraintes'], 'string', 'max' => 255],
        ];
    }

    // === RELATIONS ESSENTIELLES (seulement celles utilisées) ===
    public function getConducteur0()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    public function getTrajet0()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    public function getTypeVehicule() 
    {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }

    public function getMarqueVehicule() 
    {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }

    // === MÉTHODES UTILES POUR LA RECHERCHE ===
    
    public function getRemainingPlaces()
    {
        $reserved = (int) Reservation::find()->where(['voyage' => $this->id])->sum('nbplaceresa');
        return max(0, (int)$this->nbplacedispo - $reserved);
    }

    public function calculerCoutParPassager()
    {
        return $this->trajet0 ? (float)$this->tarif * (float)$this->trajet0->distance : 0;
    }
    public function isComplete()
    {
        return $this->getRemainingPlaces() <= 0;
    }


    // === MÉTHODE STATIQUE UTILE ===
    public  function getVoyagesByTrajetId($idTrajet)
    {
        return self::find()->where(['trajet' => $idTrajet])->all();
    }
}