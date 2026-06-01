<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\MetricPhoneClick;

/**
 * MetricPhoneClickSearch represents the model behind the search form of `common\models\MetricPhoneClick`.
 */
class MetricPhoneClickSearch extends MetricPhoneClick
{
    public $city_id;
    public $property_address;

    public $clickAtRange;
    public $clickAtStart;
    public $clickAtEnd;

    public function behaviors()
    {
        return [
            [
                'class' => \kartik\daterange\DateRangeBehavior::class,
                'attribute' => 'clickAtRange',
                'dateStartAttribute' => 'clickAtStart',
                'dateEndAttribute' => 'clickAtEnd',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'created_at', 'used_to_sort', 'sorting_points', 'city_id'], 'integer'],
            [['ip', 'business_id', 'property_address', 'clickAtRange'], 'safe'],
            [['sms_sent'], 'boolean'],
        ];
    }

    /**
     * {@inheritdoc}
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
        $query = MetricPhoneClick::find()
            ->joinWith(['business.property', 'business.city'])
            ->orderBy(['created_at' => SORT_DESC]);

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
            'ip' => $this->ip ? inet_pton($this->ip) : $this->ip,
            'metric_phone_click.created_at' => $this->created_at,
            'used_to_sort' => $this->used_to_sort,
            'property.id' => $this->business_id,
            'metric_phone_click.sorting_points' => $this->sorting_points,
            'city.id' => $this->city_id,
            'sms_sent' => $this->sms_sent,
        ]);

        $query->andFilterWhere([
            'between',
            'metric_phone_click.created_at',
            $this->clickAtStart,
            $this->clickAtEnd
        ]);

        $query->andFilterWhere(['like', 'property.address', $this->property_address]);

        return $dataProvider;
    }
}
