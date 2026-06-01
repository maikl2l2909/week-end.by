<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.02.2020
 * Time: 10:19
 */

namespace backend\controllers;

use backend\models\search\ReportAdvertisingStatisticsSearch;
use common\models\Business;
use common\models\Category;


class ReportController extends \yii\web\Controller
{
    public $behaviorOffStatus = false;

    public function actionAdvertisingStatistics()
    {
        // см. city модель, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;

        \Yii::$app->formatter->numberFormatterOptions = [];

        $searchModel = new ReportAdvertisingStatisticsSearch();
        $dataProviderProperty = $searchModel->search(\Yii::$app->request->queryParams, Business::CATEGORY_PROPERTY);
        $dataProviderOtherBusiness = $searchModel->search(\Yii::$app->request->queryParams);

        $dataProviderProperty->pagination = false;
        $dataProviderProperty->sort->defaultOrder = ['order_sort' => SORT_ASC];
        $cities = $dataProviderProperty->getModels();

        $dataProviderOtherBusiness->pagination = false;
        $otherAdsCities = $dataProviderOtherBusiness->getModels();

        return $this->render('advertising-statistics', [
            'cities' => $cities,
            'otherAdsCities' => $otherAdsCities,
            'searchModel' => $searchModel,
        ]);
    }
}