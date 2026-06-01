<?php

namespace frontend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Property;

/**
 * PropertySearch represents the model behind the search form about `common\models\Property`.
 */
class PropertySearch extends Property
{
    public $cityDistrictsAndNeighbourhoods;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'rooms', 'guests', 'price', 'city_id', 'city_district_id', 'neighbourhood_id', 'metro_station_id', 'client_id', 'created_by', 'updated_by', 'status', 'created_at', 'updated_at', 'clicked_at', 'position', 'click_position'], 'integer'],
            [['slug', 'address', 'district', 'email', 'owner_name', 'description'], 'safe'],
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
            ->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityID])
            ->with(['business.businessPhotos', 'business.city', 'metroStations'])
            ->joinWith(['business', 'metroStations'], false)
            ->orderBy('position ASC, clicked_at ASC')
            ->groupBy('id');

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
            //'rooms' => $this->rooms,
            //'guests' => $this->guests,
            'price' => $this->price,
            '{{%business}}.city_id' => $this->city_id,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            // 'metro_station_id' => $this->metro_station_id,
            '{{%business}}.client_id' => $this->client_id,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            '{{%business}}.status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'clicked_at' => $this->clicked_at,
            'position' => $this->position,
            'click_position' => $this->click_position,
            '{{%property_metro_station}}.metro_station_id' => $this->metro_station_id,
        ]);

        $query->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'address', $this->address])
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
        
        return $dataProvider;
    }
}
