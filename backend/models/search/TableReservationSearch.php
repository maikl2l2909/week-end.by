<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TableReservation;

/**
 * TableReservationSearch represents the model behind the search form about `common\models\TableReservation`.
 */
class TableReservationSearch extends TableReservation
{
    public $daterange,
           $date_from,
           $date_to;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'place_id', 'user_phone', 'reservation_date', 'guests', 'status', 'created_at', 'updated_at'], 'integer'],
            [['user_name', 'comment', 'ip', 'daterange', 'date_from', 'date_to'], 'safe'],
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
    public function search($params, $id = null)
    {
        if($id) {
            $query = TableReservation::find()->where(['place_id' => $id]);
        } else {
            $query = TableReservation::find();
        }
        // add conditions that should always apply here

        if(isset($params['daterange'])) {
            $this->daterange = $params['daterange'];
            self::fillPeriodDates();
        }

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
            'place_id' => $this->place_id,
            //'user_phone' => $this->user_phone,
            'reservation_date' => $this->reservation_date,
            'guests' => $this->guests,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'user_name', $this->user_name])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['like', 'ip', $this->ip])
            ->andFilterWhere(['like', 'user_phone', $this->user_phone]);

        if ($this->date_from && $this->date_to) {
            $query->andFilterWhere(['>=', 'created_at', $this->date_from]);
            $query->andFilterWhere(['<=', 'created_at', $this->date_to]);
        }

        return $dataProvider;
    }

    public function fillPeriodDates()
    {
        if (preg_match('/^([\w-]+)\s\/\s([\w-]+)$/', $this->daterange, $matches)) {
            $this->date_from = strtotime($matches[1]);
            $this->date_to = strtotime($matches[2]);
        }
    }
}
