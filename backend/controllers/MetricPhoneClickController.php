<?php

namespace backend\controllers;

use common\models\City;
use Yii;
use common\models\MetricPhoneClick;
use backend\models\search\MetricPhoneClickSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use function GuzzleHttp\Promise\all;

/**
 * MetricPhoneClickController implements the CRUD actions for MetricPhoneClick model.
 */
class MetricPhoneClickController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all MetricPhoneClick models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MetricPhoneClickSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $cities = ArrayHelper::map(City::findAll(['status' => STATUS_ACTIVE]), 'id','name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'cities' => $cities
        ]);
    }

    /**
     * Finds the MetricPhoneClick model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MetricPhoneClick the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MetricPhoneClick::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
