<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.02.2020
 * Time: 12:13
 */

namespace backend\models\search;

use common\models\Business;
use common\models\City;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\ActiveQuery;

class ReportAdvertisingStatisticsSearch extends City
{
    /**
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */

    public
        $startDate,
        $endDate,
        $periodParam
    ;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['periodParam'], 'safe'],

            // startDate, endDate
            [['startDate'], 'default', 'value' => (new \DateTime)->modify('-1 month')->format('Y-m-d')],
            [['startDate'], 'required', 'message' => 'Укажите дату начала периода'],
            [['endDate'], 'default', 'value' => (new \DateTime)->format('Y-m-d')],
            [['endDate'], 'required', 'message' => 'Укажите дату окончания периода'],
            [['startDate', 'endDate'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function search($params, $category_id = null)
    {
        $query = City::find()
            ->select([
                'city.*',
                'statisticsCityCategory.averageCountPaidProperties'
            ])
            ->where(['status' => STATUS_ACTIVE])
            ->indexBy('id')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->periodParam) {
            switch ($this->periodParam) {
                case 'week' : {
                        $this->startDate = (new \DateTime)->modify('-7 day')->format('Y-m-d');
                        $this->endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                }; break;
                case 'two_week' : {
                        $this->startDate = (new \DateTime)->modify('-14 day')->format('Y-m-d');
                        $this->endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                }; break;
                case 'month' : {
                        $this->startDate = (new \DateTime)->modify('-30 day')->format('Y-m-d');
                        $this->endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                }; break;
                case 'three_month' : {
                        $this->startDate = (new \DateTime)->modify('-90 day')->format('Y-m-d');
                        $this->endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                }; break;
                default : {
                        $this->startDate = (new \DateTime)->modify('-30 day')->format('Y-m-d');
                        $this->endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                }; break;
            }
        }

        $subQueryAvgCountPaidProperies = (new \yii\db\Query)
            ->select([
                'city_id' => 'city.id',
                'averageCountPaidProperties' => new Expression('CEIL(AVG(`statistics_city_category`.`paid_listings`))')
            ])
            ->from('city')
            ->where(['between', 'statistics_city_category.date', $this->startDate, $this->endDate])
            ->groupBy('city.id')
        ;

        $category_id ?
        $subQueryAvgCountPaidProperies
            ->leftJoin('statistics_city_category', '`city`.`id` = `statistics_city_category`.`city_id` and statistics_city_category.category_id = ' . $category_id) :
        $subQueryAvgCountPaidProperies
            ->leftJoin('statistics_city_category', '`city`.`id` = `statistics_city_category`.`city_id` and NOT statistics_city_category.category_id = ' . Business::CATEGORY_PROPERTY);


        $query
            ->leftJoin(['statisticsCityCategory' => $subQueryAvgCountPaidProperies], 'city.id = statisticsCityCategory.city_id')
            ->joinWith([
                'googleAdwordsCampaigns' => function ($query) use ($category_id) {
                    /**
                     * @var $query ActiveQuery
                     */
                     $query
                        ->select('google_adwords_campaigns.*')
                        ->leftJoin('statistics_google_adwords_campaigns',
                            "statistics_google_adwords_campaigns.google_adwords_campaigns_id = google_adwords_campaigns.id
                                AND statistics_google_adwords_campaigns.date BETWEEN '$this->startDate' AND  '$this->endDate'
                            ")
                        ->addSelect([
                            'countConversions' => new Expression('SUM(conversions)'),
                            'costConversions' => new Expression('SUM(cost)')
                        ])
                        ->groupBy('google_adwords_campaigns.id')
                     ;

                    $category_id ?
                        $query->andWhere(['google_adwords_campaigns.category_id' => $category_id]) :
                        $query->andWhere(['not', ['google_adwords_campaigns.category_id' => Business::CATEGORY_PROPERTY]]);

                    return $query;
                },
                'activeYandexDirectCampaigns' => function ($query) use ($category_id) {
                    /**
                     * @var $query ActiveQuery
                     */
                    $query
                        ->select('yandex_direct_campaigns.*')
                        ->leftJoin('statistics_yandex_direct_campaigns',
                            "statistics_yandex_direct_campaigns.yandex_direct_campaigns_id = yandex_direct_campaigns.id
                             AND statistics_yandex_direct_campaigns.date BETWEEN '$this->startDate' AND  '$this->endDate'
                            ")
                        ->addSelect([
                            'countConversions' => new Expression('SUM(conversions)'),
                            'costConversions' => new Expression('SUM(cost)')
                        ])
                        ->groupBy('yandex_direct_campaigns.id')
                    ;

                    $category_id ?
                        $query->andWhere(['yandex_direct_campaigns.category_id' => $category_id]) :
                        $query->andWhere(['not', ['yandex_direct_campaigns.category_id' => Business::CATEGORY_PROPERTY]]);

                    return $query;
                },
            ])
        ;

        return $dataProvider;
    }
}