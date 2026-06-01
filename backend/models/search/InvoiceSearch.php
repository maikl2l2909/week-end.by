<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Invoice;

/**
 * InvoiceSearch represents the model behind the search form about `common\models\Invoice`.
 */
class InvoiceSearch extends Invoice
{
    public $clientEmail;
    public $clientPhone;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'client_id', 'created_at', 'updated_at'], 'integer'],
            [['total'], 'number'],
            [['payment_type', 'mass_rebill_disable_status'], 'boolean'],
            [['billed_at', 'due_date', 'paid_at', 'description', 'clientEmail', 'clientPhone'], 'safe'],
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
        $query = Invoice::find()
            ->joinWith(['client', 'client.clientPhones'])
            ->groupBy('invoice.id')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'invoice.id' => $this->id,
            'invoice.client_id' => $this->client_id,
            'total' => $this->total,
            'billed_at' => $this->billed_at,
            'due_date' => $this->due_date,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'payment_type' => $this->payment_type,
            'mass_rebill_disable_status' => $this->mass_rebill_disable_status,
        ]);

        $query
            ->andFilterWhere(['like', 'client.email', $this->clientEmail])
            ->andFilterWhere(['like', 'client_phone.phone', $this->clientPhone])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
