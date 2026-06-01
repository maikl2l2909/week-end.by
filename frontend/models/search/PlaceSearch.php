<?php

namespace frontend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Place;

/**
 * PlaceSearch represents the model behind the search form about `common\models\Place`.
 */
class PlaceSearch extends Place
{
    /**
     * @var int $cuisine_id
     * @var int $amenity_id
     * @var int $current_open
     * @var int out_of_city
     */
    public $cuisine_id,
           $amenity_id,
           $current_open,
           $out_of_city,
           $sort,
           $currency_code;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'city_id', 'metro_station_id', 'guest_count', 'place_type_id'], 'integer'],
            [['sort', 'currency_code'], 'string'],
            [['slug', 'name', 'cuisine', 'cuisine_id', 'amenity_id', 'current_open', 'out_of_city'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
    
    /**
     * Сбрасывает название модели PlaceSearch для каждого
     * параметра в адресной строке при поиске.
     * 
     * @see https://trello.com/c/MwysgKhc
     * 
     * @return string
     */
    public function formName()
    {
        return '';
    }
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $cityID)
    {
        $query = Place::find()
            ->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityID])
            ->with(['cuisine', 'business.amenity'])
            ->with('business.city')
            ->with(['business.businessPhotos', 'business.videos'])
            //->with('business.openingHours')
            ->joinWith(['placeCuisine', 'business', 'business.businessAmenities'], false)
            ->joinWith( ['placeMenuFiles', 'business.openingHours'])
            ->groupBy('id');
        // add conditions that should always apply here
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'position',
                    'clicked_at',
                    'name' => [
                        'name' => SORT_ASC,
                        '-name' => SORT_DESC,
                    ],
                ],
                'defaultOrder' => [
                    'position' => SORT_ASC,
                    'clicked_at' => SORT_ASC,
                ],
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        //$query->andFilterWhere(['place_type_id' => $placeTypeId]);
        
        // grid filtering conditions
        $query->andFilterWhere([
            '{{%place_cuisine}}.cuisine_id' => $this->cuisine_id,
            '{{%business_amenities}}.amenity_id' => $this->amenity_id,
            '{{%place}}.metro_station_id' => $this->metro_station_id,
            '{{%place}}.place_type_id' => $this->place_type_id,
            '{{%place}}.out_of_city' => $this->out_of_city,
        ]);
        
        $query->andFilterWhere(['like', '{{%place}}.name', $this->name]);
        
        $query->andFilterCompare('guest_count', '>=' . $this->guest_count);
        
        /////////////////////////////
        // ОТКРЫТЫ В ДАННЫЙ МОМЕНТ //
        /////////////////////////////
        if (true == $this->current_open) {
            $currentDay = substr(strtolower( date('l') ), 0, 3);
            $currentHour = date( 'H:i', time() );
            
            // 0 — открытый, 1 — закрытый
            $query->andFilterWhere(['like', '{{%opening_hours}}.'.$currentDay.'_off', 0]);
            $query->andFilterCompare('{{%opening_hours}}.'.$currentDay.'_from', '<=' . $currentHour);
            $query->andFilterCompare('{{%opening_hours}}.'.$currentDay.'_to', '>=' . $currentHour);
        }
        // -------------------------

        return $dataProvider;
    }
}
