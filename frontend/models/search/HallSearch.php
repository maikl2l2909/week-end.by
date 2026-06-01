<?php

namespace frontend\models\search;

use yii\data\ActiveDataProvider;
use common\models\Business;
use common\models\City;

class HallSearch extends Business
{
    public function search(array $params, City $city)
    {
        $query = Business::find()
            ->joinWith(['place', 'homestead'])
            ->with('businessPhotos', 'place.cuisine')
            ->where([
                '{{%business}}.city_id' => $city->id,
                '{{%business}}.status' => STATUS_ACTIVE,
                '{{%place}}.rent_hall' => true,
            ])->orWhere([
                '{{%business}}.city_id' => $city->id,
                '{{%business}}.status' => STATUS_ACTIVE,
                '{{%homestead}}.rent_hall' => true,
            ])
        ;
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        
        $this->load($params);
        
        if ( ! $this->validate() ) {
            return $dataProvider;
        }
                
        return $dataProvider;
    }
}
