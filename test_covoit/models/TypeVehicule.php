<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Ceci est la classe de modèle Active Record pour la table "fredouil.typeVehicule".
 * * @property int $id
 * @property string $typev
 */
class TypeVehicule extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fredouil.typevehicule';
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        // Validation minimale pour les colonnes existantes
        return [
            [['typev'], 'required'],
            [['typev'], 'string', 'max' => 255],
        ];
    }
    
    // Pas de relations ici car c'est une table de référence,
    // mais elle est liée par FK à la table Voyage.
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idtypev' => 'id']);
    }
}