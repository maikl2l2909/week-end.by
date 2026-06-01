<?php

namespace frontend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Stomatology;

/**
 * StomatologySearch represents the model behind the search form about `common\models\Stomatology`.
 */
class StomatologySearch extends Stomatology
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'client_id', 'city_id', 'city_district_id', 'neighbourhood_id', 'metro_station_id', 'parking', 'installment', 'children', 'halva', 'card_payments', 'status', 'position'], 'integer'],
            [['slug', 'name', 'description', 'address', 'email', 'UNP', 'site', 'other'], 'safe'],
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
    public function search($params, $cityID)
    {
        $query = Stomatology::find()
                ->where([
                    'business.status' => STATUS_ACTIVE,
                    'business.city_id' => $cityID,
                ])
                ->joinWith('business')
                ->orderBy('position ASC');
        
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
            '{{%business}}.client_id' => $this->client_id,
            '{{%business}}.city_id' => $this->city_id,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            'metro_station_id' => $this->metro_station_id,
            'parking' => $this->parking,
            'lat' => $this->lat,
            'lng' => $this->lng,
            //'installment' => $this->installment,
            //'children' => $this->children,
            //'halva' => $this->halva,
            //'card_payments' => $this->card_payments,
            '{{%business}}.status' => $this->status,
            'position' => $this->position,
        ]);

        if($this->installment == STATUS_ACTIVE){
            $query->andFilterWhere([
                'installment' => $this->installment,
            ]);
        }
        if($this->children == STATUS_ACTIVE){
            $query->andFilterWhere([
                'children' => $this->children,
            ]);
        }
        if($this->halva == STATUS_ACTIVE){
            $query->andFilterWhere([
                'halva' => $this->halva,
            ]);
        }

        $query->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'UNP', $this->UNP])
            ->andFilterWhere(['like', 'site', $this->site])
            ->andFilterWhere(['like', 'other', $this->other]);

        return $dataProvider;
    }
}
