<?php

namespace backend\controllers;

use common\models\Property;

class CityReportController extends \yii\web\Controller
{
    public function actionConversions()
    {
        // 1 //
        $searchForm = (new \backend\models\forms\CityReportForm)->fetch(\Yii::$app->request->queryParams);
        
        // 2 //
        $cities = (new \yii\db\Query)
            ->from('city')
            ->select('name')
            ->where(['status' => true])
            ->orderBy('name')
            ->indexBy('id')
            ->column()
        ;
        
        // 3 //
        $emptyValues = [];
        
        foreach ($cities as $id => $name) {
            $emptyValues[$id] = 0;
        }
        
        // 4 //
        $dataset = (new \common\components\datemap\DateMap)
            ->create(
                $searchForm->startDate,
                $searchForm->endDate,
                $searchForm->groupBy,
                function (\DateTime $startDate, \DateTime $endDate) use ($emptyValues) {
                    return [
                        'startDate' => $startDate->format('Y-m-d'),
                        'endDate' => $endDate->format('Y-m-d'),
                        'conversions' => $emptyValues,
                    ];
                }
            )
        ;
        
        // 5 //
        $startDateGroupMode = [
            'day' => '[[yandex_metrika_conversions.date]]',
            'week' => "IF('{$searchForm->startDate}' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY([[yandex_metrika_conversions.date]]), [[yandex_metrika_conversions.date]]), '{$searchForm->startDate}', @startDate)",
            'month' => "IF('{$searchForm->startDate}' > @startDate := DATE_FORMAT([[yandex_metrika_conversions.date]], '%Y-%m-01'), '{$searchForm->startDate}', @startDate)",
        ];
        
        $query = (new \yii\db\Query)
            ->from('yandex_metrika_conversions')
            ->select([
                'cityId' => '[[yandex_metrika_conversions.city_id]]',
                'startDate' => new \yii\db\Expression($startDateGroupMode[$searchForm->groupBy]),
                'conversionRate' => new \yii\db\Expression('sum(`statistics_city_category`.`goal_visits`) / sum(`statistics_city_category`.`visits`)'),
            ])
            ->leftJoin('statistics_city_category', '`statistics_city_category`.`city_id` = `yandex_metrika_conversions`.`city_id` 
	                AND `statistics_city_category`.`date` = `yandex_metrika_conversions`.`date`')
            ->where(['between', 'yandex_metrika_conversions.date', $searchForm->startDate, $searchForm->endDate])
            ->andWhere(['>', 'conversion_rate', 0])
            ->andWhere(['statistics_city_category.category_id' => Property::BUSINESS_CATEGORY])
            ->groupBy(['yandex_metrika_conversions.city_id', 'startDate'])
            ->orderBy([
                'yandex_metrika_conversions.date' => SORT_DESC,
                'yandex_metrika_conversions.city_id' => SORT_ASC,
            ])
        ;
        
        \Yii::$app->db
            ->createCommand('SET SESSION sql_mode=\'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION\';')
            ->execute()
        ;
        
        $report = $query->all();
        
        // 6 //
        $columnKeys = array_column($dataset, 'startDate');
        
        foreach ($report as $row) {
            $key = array_search($row['startDate'], $columnKeys);
            $dataset[$key]['conversions'][$row['cityId']] += $row['conversionRate'];
        }
        
        // 7 //
        return $this->render('conversions', [
            'searchForm' => $searchForm,
            'cities' => $cities,
            'dataset' => $dataset,
        ]);
    }
}
