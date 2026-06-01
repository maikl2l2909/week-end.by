<?php

namespace backend\controllers;

use common\models\Category;
use common\models\City;
use Yii;
use common\models\Zoom;
use backend\models\search\ZoomSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\base\Model;

/**
 * ZoomController implements the CRUD actions for Zoom model.
 */
class ZoomController extends Controller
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
     * Lists all Zoom models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ZoomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $cities = City::find()->where(['status' => STATUS_ACTIVE])->orderBy('name')->all();
        $businessCategories = Category::find()->orderBy('name')->all();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'cities' => $cities,
            'businessCategories' => $businessCategories,
        ]);
    }

    /**
     * Displays a single Zoom model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Zoom model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $count = count(Yii::$app->request->post('Zoom', []));
        $models = [new Zoom()];
        for($i = 1; $i < $count; $i++) {
            $models[] = new Zoom();
        }

        if (Model::loadMultiple($models, \Yii::$app->request->post()) && Model::validateMultiple($models)) {
            foreach ($models as $model) {
                $model->save();
            }
            return $this->redirect(['index']);
        } else {
            $cities = City::find()->where(['status' => STATUS_ACTIVE])->orderBy('name')->all();
            $businessCategories = Category::find()->orderBy('name')->all();
            $modelsZoom = [new Zoom];
            return $this->render('create', [
                'modelsZoom' => $modelsZoom,
                'cities' => $cities,
                'businessCategories' => $businessCategories,
            ]);
        }
    }

    /**
     * Updates an existing Zoom model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $cities = City::find()->where(['status' => STATUS_ACTIVE])->orderBy('name')->all();
            $businessCategories = Category::find()->orderBy('name')->all();
            return $this->render('update', [
                'model' => $model,
                'cities' => $cities,
                'businessCategories' => $businessCategories,
            ]);
        }
    }

    /**
     * Deletes an existing Zoom model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Zoom model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Zoom the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Zoom::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
