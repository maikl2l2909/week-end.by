<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\BusinessPosition;

/**
 * BusinessPositionSearch represents the model behind the search form of `common\models\BusinessPosition`.
 */
class BusinessPositionSearch extends BusinessPosition
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'city_id', 'category_id', 'subcategory_id', 'business_id', 'type', 'unique', 'count_free_adverts'], 'integer'],
            [['price', 'next_price'], 'number'],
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
        $query = BusinessPosition::find();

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
            'city_id' => $this->city_id,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'business_id' => $this->business_id,
            'type' => $this->type,
            'price' => $this->price,
            'next_price' => $this->next_price,
            'unique' => $this->unique,
            'count_free_adverts' => $this->count_free_adverts,
        ]);

        return $dataProvider;
    }
}
