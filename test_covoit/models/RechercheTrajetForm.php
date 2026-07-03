<?php
namespace app\models;

use yii\base\Model;
use Yii;
use yii\db\Query;

class RechercheTrajetForm extends Model
{
    public $depart;
    public $arrivee;
    
    public $nbBagages;         
    
    public $nbPassagers;   

    public function rules()
    {
        return [
            [['depart', 'arrivee'], 'required'],
            [['depart', 'arrivee'], 'string', 'max' => 255],
            
            ['nbPassagers', 'integer', 'min' => 1, 'message' => 'Minimum 1 passager.'],             
            ['nbBagages', 'integer', 'min' => 0, 'message' => 'Le nombre de bagages ne peut pas être négatif'],
        ];
           
       
    }

    public function attributeLabels()
    {
        return [
            'depart' => 'Départ',
            'arrivee' => 'Arrivée',            
            'nbBagages' => 'Nombre de bagages',           
            'nbPassagers' => 'Nombre de passagers', 
        ];
    }
    /**
     * Récupère les contraintes DISTINCTES présentes dans la table voyage
     */
    public static function getContraintesFromDatabase()
    {
        try {
            $contraintes = (new Query())
                ->select(['contraintes'])
                ->from('fredouil.voyage')
                ->where(['not', ['contraintes' => null]])
                ->andWhere(['<>', 'contraintes', ''])
                ->andWhere(['<>', 'LOWER(contraintes)', 'aucune'])
                ->distinct()
                ->orderBy(['contraintes' => SORT_ASC])
                ->all();
            
            // Préparer le tableau d'options
            $options = ['' => 'Toutes contraintes'];
            
            foreach ($contraintes as $contrainte) {
                $text = trim($contrainte['contraintes']);
                if (!empty($text)) {
                    $options[$text] = $text;
                }
            }
            
            return $options;
            
        } catch (\Exception $e) {
            // Fallback en cas d'erreur
            \Yii::error('Erreur lors de la récupération des contraintes: ' . $e->getMessage());
            return [
                '' => 'Toutes contraintes',
                'fumeur' => 'Fumeur',
                'non-fumeur' => 'Non-fumeur',
                'animaux' => 'Animaux',
            ];
        }
    }
}



