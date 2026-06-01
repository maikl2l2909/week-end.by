<?php

namespace console\controllers;

use common\models\Period;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;
use yii\db\Expression;
use yii\helpers\Console;

class PeriodController extends \yii\console\Controller
{
    public function actionUpdateColumnPositionInPeriodTable()
    {
        //  php yii period/update-column-position-in-period-table

        $start = microtime(true);
        $periods = Period::find()->all();
        foreach ($periods as $period) {
            $position = explode('стр',trim(strtok($period->description, "\t\n\r(")));
            $position = (int)preg_replace('/[^0-9]/', '', end($position));
            if($position > 0 && $position <= 1500) {
                \Yii::$app->db->createCommand(new Expression("
                    UPDATE period
                    SET
                    position = $position
                    WHERE  id = $period->id
                "))->execute();
            }
        }

        Console::output('Времея загрузки улиц: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
