<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\LongTermRental;

/**
 * LongTermRentalSearch represents the model behind the search form about `common\models\LongTermRental`.
 *
 * @property string $phone
 * @property integer $city_id
 */
class LongTermRentalSearch extends LongTermRental
{
    public $sort;
    public $created_by;
    public $phone;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'business_id', 'rooms', 'price', 'city_id', 'city_district_id', 'neighbourhood_id', 'client_id'], 'integer'],
            [['sort', 'phone'], 'string'],
            [['slug', 'address', 'description'], 'safe'],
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
        $query = LongTermRental::find()
            ->joinWith(['business.businessPhones'])
            ->groupBy('long_term_rental.id')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'business.created_at' => SORT_DESC,
                ],
                'attributes' => [
                    'business.created_at',
                ],
            ]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'long_term_rental.id' => $this->id,
            'business.city_id' => $this->city_id,
            'business_id' => $this->business_id,
            'rooms' => $this->rooms,
            'price' => $this->price,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            'business.created_by' => $this->created_by,
        ]);

        $query->andFilterWhere(['like', 'address', $this->address]);
        $query->andFilterWhere(['like', '{{%business_phone}}.phone', $this->phone]);

        return $dataProvider;
    }
}
