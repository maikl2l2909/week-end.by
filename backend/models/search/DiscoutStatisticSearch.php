<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\DiscoutStatistic;

/**
 * DiscoutStatisticSearch represents the model behind the search form about `backend\models\DiscoutStatistic`.
 */
class DiscoutStatisticSearch extends DiscoutStatistic
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'discount_rate', 'sms_send_date', 'expiration_date'], 'integer'],
            [['phone_number'], 'safe'],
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
        $query = DiscoutStatistic::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'discount_rate' => $this->discount_rate,
            'sms_send_date' => $this->sms_send_date,
            'expiration_date' => $this->expiration_date,
        ]);

        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);

        return $dataProvider;
    }
}
