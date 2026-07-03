<?php
namespace app\models;

use yii\data\ActiveDataProvider;

class VoyageSearch extends Voyage
{
    public $depart;
    public $arrivee;
    public $nbPassagers;
    public $nbBagages;
    
    public function rules()
    {
        return [
            [['depart', 'arrivee'], 'string'],
            [['nbPassagers', 'nbBagages'], 'integer', 'min' => 0],
        ];
    }
    
    public function search($params)
    {
        $query = Voyage::find()
            ->alias('v')
            ->joinWith([
                'trajet0 t', 
                'typeVehicule tv', 
                'marqueVehicule mv',
                'conducteur0 c'
            ]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => [
                'defaultOrder' => ['heuredepart' => SORT_ASC], // ← CORRECTION : sans 'v.'
            ],
        ]);
        
        if (!$this->load($params) || !$this->validate()) {
            return $dataProvider;
        }
        
        // Filtre par villes
        if ($this->depart) {
            $query->andWhere(['ILIKE', 't.depart', trim($this->depart)]);
        }
        if ($this->arrivee) {
            $query->andWhere(['ILIKE', 't.arrivee', trim($this->arrivee)]);
        }
        
        // Filtre par bagages
        if ($this->nbBagages > 0) {
            $query->andWhere(['>=', 'v.nbbagage', $this->nbBagages]);
        }
        
        // Filtre par passagers - 
        if ($this->nbPassagers > 0) {
            // Solution simple : filtrer sur nbplacedispo uniquement
            
            $query->andWhere([
                'or',
                ['>=', 'v.nbplacedispo', $this->nbPassagers],
                ['=', 'v.nbplacedispo', 0]
            ]);
        }
        
        return $dataProvider;
    }
}