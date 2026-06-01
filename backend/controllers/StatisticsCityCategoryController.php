<?php

namespace backend\controllers;

use Yii;
use common\models\StatisticsCityCategory;
use backend\models\search\StatisticsCityCategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * StatisticsCityCategoryController implements the CRUD actions for StatisticsCityCategory model.
 */
class StatisticsCityCategoryController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all StatisticsCityCategory models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StatisticsCityCategorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $totals = [
            'googleAdwordsClicks' => $dataProvider->query->sum('google_adwords_clicks') ?? 0,
            'googleAdwordsCost' => $dataProvider->query->sum('google_adwords_cost') ?? 0,
            'visits' => $dataProvider->query->sum('visits') ?? 0,
            'goalVisits' => $dataProvider->query->sum('goal_visits') ?? 0,
            'yandexDirectClicks' => $dataProvider->query->sum('yandex_direct_clicks') ?? 0,
            'yandexDirectCost' => $dataProvider->query->sum('yandex_direct_cost') ?? 0,
        ];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'totals' => $totals,
        ]);
    }

    /**
     * Finds the StatisticsCityCategory model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return StatisticsCityCategory the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StatisticsCityCategory::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
