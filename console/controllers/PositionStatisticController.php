<?php

namespace console\controllers;

class PositionStatisticController extends \yii\console\Controller
{
    public function afterAction($action, $result)
    {
        $result = parent::afterAction($action, $result);
        
        $wastedTime = microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
        $consoleOutput = sprintf('Wasted time: %.2F sec', round($wastedTime, 2));
        \yii\helpers\Console::output($consoleOutput);
        
        return $result;
    }
    
    public function actionClearDataAfter30Days() // position-statistic/clear-data-after-30-days
    {
        \common\models\PositionStatistic::deleteAll(['<', 'date', (new \DateTime)->modify('-30 days')->format('Y-m-d')]);
    }
}
