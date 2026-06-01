<?php

namespace frontend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Homestead;

/**
 * HomesteadSearch represents the model behind the search form about `common\models\Homestead`.
 */
class HomesteadSearch extends Homestead
{
    public $cityDistrictsAndNeighbourhoods,
           $sort,
           $currency_code;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'position', 'business_id', 'guests', 'price_per_guest', 'price_per_house', 'city_id', 'client_id', 'status'], 'integer'],
            [['name', 'address', 'description', 'email'], 'safe'],
            [['sort', 'currency_code'], 'string'],
            [['lat', 'lng'], 'number'],
        ];
    }

    // заменит ?HomesteadSearch[guests]=1 на ?guests=1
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
        $query = Homestead::find()
            ->where(['business.status' => STATUS_ACTIVE, 'business.city_id' => $cityID])
            ->leftJoin('business_phone', 'business_phone.business_id = homestead.business_id')
            ->joinWith('business')
            ->with('business.videos')
            ->groupBy('id');

        //Районы и микрорайоны из DropDownList
        /*if (isset($params['cityDistrictsAndNeighbourhoods'])) {
            $cityDistrictsAndNeighbourhoods = explode('-', $params['cityDistrictsAndNeighbourhoods']);
            if ($cityDistrictsAndNeighbourhoods[0] == 'citydistrict') {
                $this->city_district_id = $cityDistrictsAndNeighbourhoods[1];
            } elseif ($cityDistrictsAndNeighbourhoods[0] == 'neighbourhood') {
                $this->neighbourhood_id = $cityDistrictsAndNeighbourhoods[1];
            }
        }*/

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'price_per_house' => [
                        'price_per_house' => SORT_ASC,
                        '-price_per_house' => SORT_DESC,
                    ],
                    'name' => [
                        'name' => SORT_ASC,
                        '-name' => SORT_DESC,
                    ]
                ]
            ],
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
            'position' => $this->position,
            'business_id' => $this->business_id,
            '{{%business}}.city_id' => $this->city_id,
            '{{%business}}.client_id' => $this->client_id,
            'price_per_guest' => $this->price_per_guest,
            'price_per_house' => $this->price_per_house,
            'lat' => $this->lat,
            'lng' => $this->lng,
            '{{%business}}.status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', '{{%business_phone}}.phone', $this->phone]);

        $query->andFilterCompare('guests', '>=' . $this->guests);

        return $dataProvider;
    }
}
