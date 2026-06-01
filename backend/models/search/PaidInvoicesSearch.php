<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 29.10.2019
 * Time: 14:27
 */

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Invoice;
use yii\db\Expression;

class PaidInvoicesSearch extends Invoice
{
    /**
     * @var string $groupBy   Режим группировки (day, week, month)
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */

    public
        $groupBy,
        $startDate,
        $endDate
    ;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'client_id', 'created_at', 'updated_at'], 'integer'],
            [['total'], 'number'],
            [['billed_at', 'due_date', 'paid_at', 'description'], 'safe'],

            // groupBy
            [['groupBy'], 'default', 'value' => 'day'],
            [['groupBy'], 'required', 'message' => 'Выберите режим группировки'],
            [['groupBy'], 'match', 'pattern' => '~(day|week|month)~'],

            // startDate, endDate
            [['startDate'], 'default', 'value' => (new \DateTime)->modify('-1 month')->format('Y-m-d')],
            [['startDate'], 'required', 'message' => 'Укажите дату начала периода'],
            [['endDate'], 'default', 'value' => (new \DateTime)->format('Y-m-d')],
            [['endDate'], 'required', 'message' => 'Укажите дату окончания периода'],
            [['startDate', 'endDate'], 'date', 'format' => 'php:Y-m-d'],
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
            ->select([
                'amount' => new Expression('SUM(invoice.total)'),
            ])
            ->andWhere(['not', ['invoice.paid_at' => null]])
            ->orderBy('startDate desc')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $groupMode = [
            'day' => [
                'startDate' => new Expression('@startDate := [[paid_at]]'),
                'endDate' => new Expression('@startDate'),
            ],
            'week' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY([[paid_at]]), [[paid_at]]), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := TIMESTAMPADD(DAY, 6 -WEEKDAY([[paid_at]]), [[paid_at]]), '$this->endDate', @endDate)"),
            ],
            'month' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := DATE_FORMAT([[paid_at]], '%Y-%m-01'), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := LAST_DAY([[paid_at]]), '$this->endDate', @endDate)"),
            ],
        ];

        $dataProvider->query
            ->addSelect(['startDate' => $groupMode[$this->groupBy]['startDate']])
            ->addSelect(['endDate' => $groupMode[$this->groupBy]['endDate']])
            ->andWhere(['>=', 'paid_at', $this->startDate])
            ->andWhere(['<=', 'paid_at', $this->endDate])
            ->groupBy('[[startDate]]')
        ;

        return $dataProvider;
    }

}