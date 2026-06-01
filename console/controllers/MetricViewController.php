<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 16.05.2019
 * Time: 11:25
 */

namespace console\controllers;

use common\models\MetricView;
use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\Console;

class MetricViewController extends Controller
{
    //  php yii metric-view/metric-views-per-month
    public function actionMetricViewsPerMonth()
    {
        $start = microtime(true);

        $metricOnMonth = MetricView::find()
            ->select([
                'business_id',
                'unique_users' => new Expression('COUNT(DISTINCT `ip`)'),
                'views' => new Expression('COUNT(*)'),
                'date' => new Expression('DATE_FORMAT(FROM_UNIXTIME(`created_at`, \'%Y-%m-%d\'), \'%Y-%m-01\')'),
            ])
            ->where(['<', 'created_at',  mktime(0, 0, 0, date('m'), 1)])
            ->groupBy(['business_id', 'date'])
            ->asArray()
            ->all();
        ;
        Console::output('Start: ' . round(microtime(true) - $start, 2) . ' s');

        \Yii::$app->db->createCommand()->batchInsert('metric_view_month', ['business_id', 'unique_users', 'views', 'date'], $metricOnMonth)->execute();

        Console::output('Insert {{%metric_view_month}} time: ' . round(microtime(true) - $start, 2) . ' s');

        \Yii::$app->db->createCommand()->truncateTable('metric_view')->execute();

        Console::output('Delete {{%metric_view_month}} time: ' . round(microtime(true) - $start, 2) . ' s');
    }
}