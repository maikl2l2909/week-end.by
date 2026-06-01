<?php

namespace backend\helpers;

class CityReportHelper
{
    public function formatDateOrPeriod(\backend\models\forms\CityReportForm $searchForm, $data)
    {
        return ('day' === $searchForm->groupBy)
            ? \Yii::$app->formatter->asDate($data['startDate'], 'dd.MM.y')
            : sprintf(
                '%s — %s',
                \Yii::$app->formatter->asDate($data['startDate'], 'dd.MM.y'),
                \Yii::$app->formatter->asDate($data['endDate'], 'dd.MM.y')
            )
        ;
    }
}
