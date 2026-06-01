<?php

namespace console\controllers;

use common\models\MetricPhoneClick;
use yii\console\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class MetricPhoneClickController extends Controller
{

    /**
     * @throws \yii\base\InvalidConfigException
     * @throws \yii\httpclient\Exception
     * запись json данных в таблицу metric_phone_clicks из api по ip
     * metric-phone-click/add-city-metric-phone-click
     */
    public function actionAddCityMetricPhoneClick()
    {
        $start = microtime(true);

        $metricPhoneClicks = MetricPhoneClick::find()->orderBy(['id' => SORT_DESC])->asArray();

        foreach ($metricPhoneClicks->batch() as $metricPhoneClicksPackage) {

            $ipsColumn = ArrayHelper::getColumn($metricPhoneClicksPackage, 'ip');
            $ipsConvert = array_map(function ($n) { return inet_ntop($n); }, $ipsColumn);
            $client = new \yii\httpclient\Client();
            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('http://ip-api.com/batch?lang=ru')
                ->setOptions([
                    'method' => 'POST',
                    'user_agent' => 'Batch-Example/1.0',
                    'header' => 'Content-Type: application/json',
                    'content' => json_encode($ipsConvert)
                ])
                ->send();

            $geoIpData = $response->data;

            $results = [];

            for ($i = 0, $all = count($geoIpData); $i < $all; $i++) {
                $results[] = array_merge($metricPhoneClicksPackage[$i], [ 'geoIpValue' => $geoIpData[$i]]);
            }

            foreach($results as $result) {
                $model = MetricPhoneClick::findOne($result['id']);
                $model->geo_ip = json_encode($result['geoIpValue']);
                $model->save();
            }
            sleep(4);
        }



        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');

    }

    /**
     * удаление кликов до 2019.12.31 24:00
     * metric-phone-click/delete-metric
     */
    public function actionDeleteMetric()
    {
        $start = microtime(true);

        $metricPhoneClicks = MetricPhoneClick::deleteAll(['<=', 'created_at', 1577836800]);

        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
