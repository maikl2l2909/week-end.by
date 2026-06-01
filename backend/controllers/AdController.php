<?php

namespace backend\controllers;

use backend\models\search\AdSearch;
use common\models\Business;
use common\models\Category;
use common\models\City;
use common\traits\FormAjaxValidationTrait;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * AdController implements the CRUD actions for Business model.
 */
class AdController extends Controller
{
    use FormAjaxValidationTrait;

    public function actionIndex()
    {
        $searchModel = new AdSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        /*$dataProvider->sort = [
            'defaultOrder' => ['published_at' => SORT_DESC],
        ];*/

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param integer $id
     *
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $ad = $this->findModel($id);

        $this->performAjaxValidation($ad);

        if ($ad->load(Yii::$app->request->post()) && $ad->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $ad,
            'categories' => Category::find()->all(),
            'cities' => City::find()->all(),

        ]);
    }

    /**
     * @param integer $id
     *
     * @return Business the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Business::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');

    }
}
