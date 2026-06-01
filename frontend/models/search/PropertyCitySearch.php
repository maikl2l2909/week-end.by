<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 30.08.2019
 * Time: 10:12
 */

namespace frontend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Property;

/**
 * Class PropertyCitySearch
 * @package frontend\models\search
 * @property array $ad_subway_stations
 */
class PropertyCitySearch extends Property
{
    public $cityDistrictsAndNeighbourhoods,
        $amenity_ids,
        $sort,
        $currency_code,
        $ad_subway_stations
    ;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'rooms', 'guests', 'price', 'city_id', 'city_district_id', 'neighbourhood_id',
                'client_id', 'status', 'position', 'click_position', 'street_id', 'sorting_points'], 'integer'],
            [['sort', 'currency_code'], 'string'],
            [['slug', 'address', 'district', 'email', 'owner_name', 'amenity_ids', 'description', 'street_ids', 'ad_subway_stations'], 'safe'],
            [['lat', 'lng'], 'number'],
        ];
    }

    // заменит ?PropertySearch[guests]=1 на ?guests=1
    public function formName()
    {
        return '';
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
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $cityID)
    {
        $query = Property::find()
            ->select([
                'property.*',
                'distanceToMetro' => '6371 * acos (
                      cos ( radians(`metro_station`.`lat`) )
                      * cos( radians( `property`.`lat` ) )
                      * cos( radians( `property`.`lng` ) - radians(`metro_station`.`lng`) )
                      + sin ( radians(`metro_station`.`lat`) )
                      * sin( radians( `property`.`lat` ) ))',
                'countAmenity' => 'COUNT(DISTINCT amenity_id)'

            ])
            ->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityID])
            ->with(['business.businessPhotos', 'business.city', 'business.subwayStations', 'business.videos', 'street', 'neighbourhood', 'cityDistrict'])
            ->joinWith(['business', 'business.subwayStations', 'business.businessAmenities'], false)
            ->groupBy('id')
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
                                'position',
                                //'clicked_at',
                                'sorting_points',
                                'price' => [
                                    'price' => SORT_ASC,
                                    '-price' => SORT_DESC,
                                ],
                            ],
                            'defaultOrder' => [
                                'position' => SORT_ASC,
                                //'clicked_at' => SORT_ASC,
                                'sorting_points' => SORT_ASC,
                            ],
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
            'id' => $this->id,
            'price' => $this->price,
            '{{%business}}.city_id' => $this->city_id,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            '{{%business}}.client_id' => $this->client_id,
            'lat' => $this->lat,
            'lng' => $this->lng,
            '{{%business}}.status' => $this->status,
            'position' => $this->position,
            'business_amenities.amenity_id' => $this->amenity_ids,
            'click_position' => $this->click_position,
            '{{%ad_subway_station}}.subway_station_id' => $this->ad_subway_stations,
            '{{%property%}}.street_id' => $this->street_ids,
        ]);

        $query->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'district', $this->district])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'owner_name', $this->owner_name])
            ->andFilterWhere(['like', 'description', $this->description]);

        $query->andFilterCompare('guests', '>=' . $this->guests);

        if ($this->rooms) {
            if ($this->rooms == 100) {
                $query->andFilterWhere(['rooms' => $this->rooms]);
            } else {
                $query->andFilterCompare('rooms', '>=' . $this->rooms);
                $query->andFilterWhere(['!=', 'rooms', 100]);
            }

            $query->orderBy('rooms ASC, position ASC');
        }

        if(isset($this->amenity_ids) && !empty($this->amenity_ids))
            $query->having(['countAmenity' => count($this->amenity_ids)]);

        return $dataProvider;
    }
}