<?php

namespace backend\controllers;

use backend\models\search\UniversalBusinessSearch;
use common\models\PlaceType;
use Yii;
use common\models\BusinessPosition;
use backend\models\search\BusinessPositionSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\Category;
use common\models\City;
use yii\base\Model;
use common\models\UniversalBusinessCategory;

/**
 * BusinessPositionController implements the CRUD actions for BusinessPosition model.
 */
class BusinessPositionController extends Controller
{
    /**
     * @inheritdoc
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
     * Lists all BusinessPosition models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BusinessPositionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->orderBy('name')->all();
        $cities = ArrayHelper::map($cities, 'id', 'name');

        $businessCategories = Category::find()->orderBy('name')->all();
        $businessCategories = ArrayHelper::map($businessCategories, 'id', 'name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'cities' => $cities,
            'businessCategories' => $businessCategories,
        ]);
    }

    /**
     * Displays a single BusinessPosition model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new BusinessPosition model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $count = count(Yii::$app->request->post('BusinessPosition', []));
        $models = [new BusinessPosition()];
        for($i = 1; $i < $count; $i++) {
            $models[] = new BusinessPosition();
        }

        if (Model::loadMultiple($models, \Yii::$app->request->post()) && Model::validateMultiple($models)) {
            foreach ($models as $model) {
                $model->save();
            }
            return $this->redirect(['index']);
        } else {
            $cities = City::find()->where(['status' => STATUS_ACTIVE])->orderBy('name')->all();
            $businessCategories = Category::find()->orderBy('name')->all();
            $placeType = ArrayHelper::map(PlaceType::find()->all(), 'id', 'name');
            $businessPositionModels = [new BusinessPosition];
            return $this->render('create', [
                'businessPositionModels' => $businessPositionModels,
                'cities' => $cities,
                'placeType' => $placeType,
                'businessCategories' => $businessCategories,
            ]);
        }
    }

    /**
     * Updates an existing BusinessPosition model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing BusinessPosition model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the BusinessPosition model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return BusinessPosition the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BusinessPosition::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRemoveBusinessFromPosition($id, $slug)
    {
        $model = $this->findModel($id);

        UniversalBusinessCategory::$category_name = $model->category->name_eng;

        $businessModel = UniversalBusinessCategory::find()->where(['business_id' => $model->business_id])->one();
        $businessModel->updateAttributes(['position' => null]);

        if ($model->next_price) {
            $model->price = $model->next_price;
            $model->next_price = null;
            $model->business_id = null;
            $model->save();
        } else {
            $model->updateAttributes(['business_id' => null]);
        }

        return $this->redirect(['city-position/business-unique-positions', 'slug' => $slug, 'categoryID' => $model->category->id]);
    }

    public function actionAddBusinessOnPosition($position_id, $business_id,  $slug)
    {
        $model = $this->findModel($position_id);

        $city = City::find()->where(['status' => STATUS_ACTIVE])->andWhere(['id' => $model->city_id])->one();
        $oldPosition = BusinessPosition::find()->where(['city_id' => $city->id, 'business_id' => $business_id])->one();

        if ($oldPosition) {
            $oldPosition->updateAttributes(['business_id' => null]);
        }

        $model->updateAttributes(['business_id' => $business_id]);

        UniversalBusinessCategory::$category_name = $model->category->name_eng;
        $businessModel = UniversalBusinessCategory::find()->where(['business_id' => $model->business_id])->one();

        $businessModel->updateAttributes(['position' => $model->type, 'status' => STATUS_ACTIVE]);

        return $this->redirect(['city-position/business-unique-positions', 'slug' => $slug, 'categoryID' => $model->category_id]);
    }

    public function actionBusinessList($position_id, $slug, $categoryID)
    {
        $model = $this->findModel($position_id);

        $city = City::find()->where(['status' => STATUS_ACTIVE])->andWhere(['id' => $model->city_id])->one();

        $searchModel = new UniversalBusinessSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $city->id, $categoryID);

        $cities = City::find()->where(['status' => STATUS_ACTIVE])->all();

        return $this->renderAjax('businessList', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'position_id' => $position_id,
            'slug' => $slug,
            'cities' => $cities,
            'categoryID' => $categoryID,
        ]);
    }
}
