<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Period;

/**
 * PeriodSearch represents the model behind the search form about `common\models\Period`.
 */
class PeriodSearch extends Period
{
    public $city_id;
    public $paid_at;
    public $startDateInvoice;
    public $endDateInvoice;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'business_id', 'invoice_id', 'created_at', 'updated_at', 'city_id', 'position'], 'integer'],
            [['start_date', 'end_date', 'description', 'paid_at', 'startDateInvoice', 'endDateInvoice'], 'safe'],
            [['total'], 'number'],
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
        $query = Period::find()
            ->joinWith(['business.city', 'invoice']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'period.id' => $this->id,
            'business_id' => $this->business_id,
            'invoice_id' => $this->invoice_id,
            'total' => $this->total,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'position' => $this->position,
            'city.id' => $this->city_id,
        ]);

        $query->andFilterWhere(['like', 'description', $this->description]);
        $query->andFilterWhere(['>=', 'start_date', $this->start_date]);
        $query->andFilterWhere(['<=', 'end_date', $this->end_date]);
        $query->andWhere(['>=', 'invoice.paid_at', $this->startDateInvoice]);
        $query->andWhere(['<=', 'invoice.paid_at', $this->endDateInvoice]);

        return $dataProvider;
    }
}
