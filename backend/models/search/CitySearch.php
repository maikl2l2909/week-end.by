<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\City;

/**
 * CitySearch represents the model behind the search form about `common\models\City`.
 */
class CitySearch extends City
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'status', 'zoom', 'created_at', 'updated_at', 'active_places_count', 'active_properties_count', 'ads_per_page', 'average_price1', 'average_price2', 'average_price3', 'average_price4', 'recommended_price1', 'recommended_price2', 'recommended_price3', 'recommended_price4'], 'integer'],
            [['slug', 'name', 'prepositional'], 'safe'],
            [['lat', 'lng'], 'number'],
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
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = City::find();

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
            'status' => $this->status,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'zoom' => $this->zoom,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'active_places_count' => $this->active_places_count,
            'active_properties_count' => $this->active_properties_count,
            'ads_per_page' => $this->ads_per_page,
            'average_price1' => $this->average_price1,
            'average_price2' => $this->average_price2,
            'average_price3' => $this->average_price3,
            'average_price4' => $this->average_price4,
            'recommended_price1' => $this->recommended_price1,
            'recommended_price2' => $this->recommended_price2,
            'recommended_price3' => $this->recommended_price3,
            'recommended_price4' => $this->recommended_price4,
        ]);

        $query->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'prepositional', $this->prepositional]);

        return $dataProvider;
    }
}
