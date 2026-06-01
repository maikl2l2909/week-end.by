<?php

namespace frontend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\LongTermRental;

/**
 * LongTermRentalSearch represents the model behind the search form of `common\models\LongTermRental`.
 * @property integer $metro_station_id
 */
class LongTermRentalCitySearch extends LongTermRental
{
    public $sort;
    public $metro_station_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['rooms', 'price', 'city_district_id', 'neighbourhood_id', 'street_id', 'metro_station_id'], 'integer'],
            [['sort'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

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
        $query = LongTermRental::find()
            ->joinWith(['neighbourhood', 'cityDistrict', 'subwayStations', 'business.city'])
            ->with(['business.businessPhotos'])
            ->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityID])
        ;

        //Районы и микрорайоны из DropDownList
        if (isset($params['cityDistrictsAndNeighbourhoods'])) {
            $cityDistrictsAndNeighbourhoods = explode('-', $params['cityDistrictsAndNeighbourhoods']);
            if ($cityDistrictsAndNeighbourhoods[0] == 'citydistrict') {
                $this->city_district_id = $cityDistrictsAndNeighbourhoods[1];
            } elseif ($cityDistrictsAndNeighbourhoods[0] == 'neighbourhood') {
                $this->neighbourhood_id = $cityDistrictsAndNeighbourhoods[1];
            }
        }

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'created_at' => [
                        'asc' => ['business.created_at' => SORT_ASC],
                        'desc' => ['business.created_at' => SORT_DESC],
                    ],
                    'price',
                ],
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'price' => $this->price,
            'city_id' => $this->city_id,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            '{{%ad_subway_station}}.subway_station_id' => $this->metro_station_id,
            'street_id' => $this->street_id
        ]);

        if($this->rooms == 4) {
            $query->andFilterWhere([
                '>=', 'rooms', $this->rooms
            ]);
        } else {
            $query->andFilterWhere([
                'rooms' => $this->rooms
            ]);
        }

        return $dataProvider;
    }
}
