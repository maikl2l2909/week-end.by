<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Place;

/**
 * PlaceSearch represents the model behind the search form about `common\models\Place`.
 */
class PlaceSearch extends Place
{
    public $created_at;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'business_id','city_id', 'status', 'position', 'place_type_id', 'client_id'], 'integer'],
            [['slug', 'name', 'email', 'address', 'description', 'phone'], 'safe'],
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
        $query = Place::find()
                ->leftJoin('business_phone', 'business_phone.business_id = place.business_id')
                ->joinWith('business')
                ->groupBy('id');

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
            '{{%place}}.id' => $this->id,
            '{{%place}}.business_id' => $this->business_id,
            '{{%business}}.city_id' => $this->city_id,
            '{{%business}}.status' => $this->status,
            'position' => $this->position,
            '{{%business}}.created_at' => $this->created_at,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'place_type_id' => $this->place_type_id,
            '{{%business}}.client_id' => $this->client_id,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', '{{%business_phone}}.phone', $this->phone]);

        return $dataProvider;
    }
}
