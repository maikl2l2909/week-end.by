<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StatisticsCityCategory;
use yii\db\Expression;

/**
 * StatisticsCityCategorySearch represents the model behind the search form about `common\models\StatisticsCityCategory`.
 */
class StatisticsCityCategorySearch extends StatisticsCityCategory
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
            [['id', 'city_id', 'category_id', 'goal_visits', 'paid_listings', 'visits', 'total_listings', 'google_adwords_clicks', 'yandex_direct_clicks'], 'integer'],
            [['positions_cost', 'google_adwords_cost', 'yandex_direct_cost'], 'number'],
            [['date'], 'safe'],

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
        $query = StatisticsCityCategory::find()
            ->select([
                'id', 'city_id', 'category_id', 'goal_visits', 'paid_listings', 'visits', 'total_listings', 'positions_cost',
                'visits' => new Expression('SUM(visits)'),
                'goal_visits' => new Expression('SUM(goal_visits)'),
                'google_adwords_clicks' => new Expression('SUM(google_adwords_clicks)'),
                'yandex_direct_clicks' => new Expression('SUM(yandex_direct_clicks)'),
                'google_adwords_cost' => new Expression('SUM(google_adwords_cost)'),
                'yandex_direct_cost' => new Expression('SUM(yandex_direct_cost)'),
            ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'date' => SORT_DESC,
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $groupMode = [
            'day' => [
                'startDate' => new Expression('@startDate := [[date]]'),
                'endDate' => new Expression('@startDate'),
            ],
            'week' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY([[date]]), [[date]]), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := TIMESTAMPADD(DAY, 6 -WEEKDAY([[date]]), [[date]]), '$this->endDate', @endDate)"),
            ],
            'month' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := DATE_FORMAT([[date]], '%Y-%m-01'), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := LAST_DAY([[date]]), '$this->endDate', @endDate)"),
            ],
        ];

        $query
            ->addSelect(['startDate' => $groupMode[$this->groupBy]['startDate']])
            ->addSelect(['endDate' => $groupMode[$this->groupBy]['endDate']])
            ->andWhere(['>=', 'date', $this->startDate])
            ->andWhere(['<=', 'date', $this->endDate])
            ->groupBy('city_id, [[startDate]]')
        ;

        $query->andFilterWhere([
            'id' => $this->id,
            //'date' => $this->date,
            'city_id' => $this->city_id,
            'category_id' => $this->category_id,
            'goal_visits' => $this->goal_visits,
            'paid_listings' => $this->paid_listings,
            'total_listings' => $this->total_listings,
            'google_adwords_clicks' => $this->google_adwords_clicks,
            'yandex_direct_clicks' => $this->yandex_direct_clicks,
            'google_adwords_cost' => $this->google_adwords_cost,
            'yandex_direct_cost' => $this->yandex_direct_cost,
        ]);

        return $dataProvider;
    }
}
