<?php

namespace backend\models\search;


use Yii;
use yii\base\Model;
use common\models\Property;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;

/**
 * PropertySearch represents the model behind the search form about `common\models\Property`.
 */
class MetricPropertySearch extends Property
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'city_id', 'status', 'position', 'uniqueMetricPhoneClick'], 'integer'],
            [['address', 'metricView', 'metricClick'], 'safe'],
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

        $metricPhoneClickUniqueSubQuery = (new Query)
            ->select([
                'business_id' => 'metric_phone_click.business_id',
                'uniqueMetricPhoneClick' => new Expression("COUNT(DISTINCT metric_phone_click.ip)")
            ])
            ->from('metric_phone_click')
            ->where(['between', 'created_at', $from, $to])
            ->groupBy('business_id')
        ;

        $metricPhoneClickSubQuery = (new Query)
            ->select([
                'business_id' => 'metric_phone_click.business_id',
                'metricClick' => new Expression("COUNT(id)")
            ])
            ->from('metric_phone_click')
            ->where(['between', 'created_at', $from, $to])
            ->groupBy('business_id')
        ;

        $metricViewSubQuery = (new Query)
            ->select([
                'business_id' => 'metric_view.business_id',
                'metricView' => new Expression("COUNT(id)")
            ])
            ->from('metric_view')
            ->where(['between', 'created_at', $from, $to])
            ->groupBy('business_id')
        ;
        
        $query = Property::find()
            ->select([
                'property.id',
                'property.address',
                'property.position',
                'property.business_id',
                'uniqueMetricPhoneClick',
                'metricView',
                'metricClick'
            ])
            ->joinWith('business.city')
            ->leftJoin(['metricPhoneClickUnique' => $metricPhoneClickUniqueSubQuery], "`metricPhoneClickUnique`.`business_id` = `property`.`business_id`")
            ->leftJoin(['metricPhoneClick' => $metricPhoneClickSubQuery], "`metricPhoneClick`.`business_id` = `property`.`business_id`")
            ->leftJoin(['metricView' => $metricViewSubQuery], "`metricView`.`business_id` = `property`.`business_id`")
            ->groupBy(['property.id'])
            ->asArray();


        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id',
                    'city_id',
                    'address',
                    'status',
                    'position',
                    'metricView',
                    'metricClick',
                    'uniqueMetricPhoneClick',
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
            '{{%property}}.id' => $this->id,
            '{{%business}}.city_id' => $this->city_id,
            '{{%business}}.status' => $this->status,
            'position' => $this->position,
        ]);

        $query->andFilterWhere(['like', 'address', $this->address]);

        if(isset($this->metricView)) {
            $query->andFilterHaving(['metricView' => $this->metricView]);
        }
        if(isset($this->metricClick)) {
            $query->andFilterHaving(['metricClick' => $this->metricClick]);
        }

        return $dataProvider;
    }
}
