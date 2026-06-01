<?php

namespace backend\models\search;

use Yii;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

use common\models\Property;

/**
 * PropertySearch represents the model behind the search form about `common\models\Property`.
 */
class PropertySearch extends Property
{
    public $complaints_count;
    public $streetName;
    public $created_at;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'business_id', 'rooms', 'guests', 'price', 'city_id', 'city_district_id', 'neighbourhood_id', 'client_id', 'status', 'position', 'click_position', 'complaints_count'], 'integer'],
            [['slug', 'address', 'district', 'email', 'owner_name', 'description', 'title', 'phone', 'street_id', 'streetName'], 'safe'],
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
        $query = Property::find()
                ->select(['{{%property}}.*', 'complaints_count' => new Expression('COUNT({{%complaints}}.id)')])
                ->joinWith(['business', 'business.complaints', 'street'])
                ->groupBy('{{%property}}.id');
        
        // add conditions that should always apply here
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'client_id',
                    'business_id',
                    'id',
                    'city_id',
                    'address',
                    'rooms',
                    'email',
                    'status',
                    'position',
                    'complaints_count',
                    'business.created_at',
                    'street_id',
                    'streetName' => [
                        'asc' => ['street.name' => SORT_ASC],
                        'desc' => ['street.name' => SORT_DESC],
                    ]
                ],
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        // Джойнит таблицу business_phone в том случае, когда идёт поиск по номеру телефона.
        // Если джойнть эту таблицу сразу, то COUNT({{%complaints}}.id) выполняется два раза.
        if ( ! empty($this->phone) ) {
            $query->leftJoin('{{%business_phone}}', '{{%business_phone}}.business_id = {{%property}}.business_id');
        }
        
        // grid filtering conditions
        $query->andFilterWhere([
            '{{%property}}.id' => $this->id,
            '{{%property}}.business_id' => $this->business_id,
            //'rooms' => $this->rooms,
            'guests' => $this->guests,
            'price' => $this->price,
            '{{%business}}.city_id' => $this->city_id,
            'city_district_id' => $this->city_district_id,
            'neighbourhood_id' => $this->neighbourhood_id,
            '{{%business}}.client_id' => $this->client_id,
            'lat' => $this->lat,
            'lng' => $this->lng,
            '{{%business}}.status' => $this->status,
            'business.created_at' => $this->created_at,
            'position' => $this->position,
            'click_position' => $this->click_position,
        ]);
        
        if ($this->rooms == 100 || $this->rooms <= 9) {
            $query->andFilterWhere(['rooms' => $this->rooms]);
        } else {
            $query->andFilterCompare('rooms', '>=' . $this->rooms);
            $query->andFilterWhere(['!=', 'rooms', 100]);
        }

        $query->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'district', $this->district])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'owner_name', $this->owner_name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', '{{%business_phone}}.phone', $this->phone])
            ->andFilterWhere(['like', 'street.name', $this->streetName])
;
        
        $query->andFilterHaving(['=', 'complaints_count', $this->complaints_count]);

        return $dataProvider;
    }
}
