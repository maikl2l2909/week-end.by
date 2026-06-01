<?php

namespace backend\models\search;


use Yii;
use yii\base\Model;
use common\models\Place;
use yii\data\ActiveDataProvider;

/**
 * PlaceSearch represents the model behind the search form about `common\models\Place`.
 */
class MetricPlaceSearch extends Place
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'city_id', 'status', 'position'], 'integer'],
            [['name', 'address', 'metricView', 'metricClick'], 'safe'],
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
     * Сбрасывает название модели MetricPlaceSearch для каждого
     * параметра в адресной строке при поиске.
     *
     * @return string
     */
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
    public function search($params)
    {
        $get = Yii::$app->request->get('daterange');
        $from = strtotime(str_replace('/', '-', substr($get, 0, 10)));
        $to = strtotime(str_replace('/', '-', substr($get,-10))) + 3600 * 24;

        if(empty($get)) {
            $from = 0;
            $to = time();
        }

        $query = Place::find()
            ->select(['place.id', 'place.name', 'place.address', 'place.position', 'place.business_id'])
            ->addSelect(['metricView' => "(SELECT COUNT(DISTINCT `metric_view`.id) FROM `metric_view` WHERE (`metric_view`.`created_at` >= {$from}) AND (`metric_view`.`created_at` <= {$to}) AND (`metric_view`.`business_id` = `place`.`business_id`))"])
            ->addSelect(['metricClick' => "(SELECT COUNT(DISTINCT `metric_phone_click`.id) FROM `metric_phone_click` WHERE (`metric_phone_click`.`created_at` >= {$from}) AND (`metric_phone_click`.`created_at` <= {$to}) AND (`metric_phone_click`.`business_id` = `place`.`business_id`))"])
            ->joinWith('business.city')
            ->groupBy(['place.id'])
            ->asArray();

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id',
                    'city_id',
                    'name',
                    'address',
                    'status',
                    'position',
                    'metricView',
                    'metricClick',
                ],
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
            '{{%place}}.id' => $this->id,
            '{{%business}}.city_id' => $this->city_id,
            '{{%business}}.status' => $this->status,
            'position' => $this->position,
        ]);

        $query->andFilterWhere(['like', 'address', $this->address]);
        $query->andFilterWhere(['like', 'name', $this->name]);

        if(isset($this->metricView)) {
            $query->andFilterHaving(['metricView' => $this->metricView]);
        }
        if(isset($this->metricClick)) {
            $query->andFilterHaving(['metricClick' => $this->metricClick]);
        }

        return $dataProvider;
    }
}
