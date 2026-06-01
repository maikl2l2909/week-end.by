<?php

namespace frontend\modules\account\controllers;

use common\models\Place;
use Yii;
use common\models\MenuPortion;
use frontend\modules\account\models\search\MenuPortionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MenuPortionController implements the CRUD actions for MenuPortion model.
 */
class MenuPortionController extends Controller
{
    public $layout = 'place';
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
     * Lists all MenuPortion models.
     * @return mixed
     */
    public function actionIndex($place_id, $menu_id, $menu_section_id, $menu_item_id)
    {
        $searchModel = new MenuPortionSearch();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $menu_item_id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'place_id' => $place->id,
            'menu_id' => $menu_id,
            'menu_section_id' => $menu_section_id,
            'menu_item_id' => $menu_item_id,
        ]);
    }

    /**
     * Displays a single MenuPortion model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($place_id, $menu_id, $menu_section_id, $menu_item_id, $menu_portion_id)
    {
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        return $this->render('view', [
            'model' => $this->findModel($menu_portion_id),
        ]);
    }

    /**
     * Creates a new MenuPortion model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($place_id, $menu_id, $menu_section_id, $menu_item_id)
    {
        $model = new MenuPortion();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $menu_id, 'menu_section_id' => $menu_section_id, 'menu_item_id' => $menu_item_id, 'menu_portion_id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'place_id' => $place->id,
                'menu_id' => $menu_id,
                'menu_section_id' => $menu_section_id,
                'menu_item_id' => $menu_item_id,
            ]);
        }
    }

    /**
     * Updates an existing MenuPortion model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($place_id, $menu_id, $menu_section_id, $menu_item_id, $menu_portion_id)
    {
        $model = $this->findModel($menu_portion_id);
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $menu_id, 'menu_section_id' => $menu_section_id, 'menu_item_id' => $menu_item_id, 'menu_portion_id' => $menu_portion_id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing MenuPortion model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($place_id, $menu_id, $menu_section_id, $menu_item_id, $menu_portion_id)
    {
        $this->findModel($menu_portion_id)->delete();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        return $this->redirect(['index', 'place_id' => $place->id, 'menu_id' => $menu_id, 'menu_section_id' => $menu_section_id, 'menu_item_id' => $menu_item_id]);
    }

    /**
     * Finds the MenuPortion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MenuPortion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MenuPortion::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
