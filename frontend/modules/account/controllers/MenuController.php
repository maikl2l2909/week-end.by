<?php

namespace frontend\modules\account\controllers;

use common\models\Place;
use frontend\modules\account\models\search\MenuSectionSearch;
use Yii;
use common\models\Menu;
use common\models\MenuSection;
use common\models\MultipleModels;
use frontend\modules\account\models\search\MenuSearch;
use yii\base\Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MenuController implements the CRUD actions for Menu model.
 */
class MenuController extends Controller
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
     * Lists all Menu models.
     * @return mixed
     */
    public function actionIndex($place_id)
    {
        $searchModel = new MenuSearch();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $place->id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'place' => $place,
        ]);
    }

    /**
     * Displays a single Menu model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($place_id,$menu_id)
    {
        $model = $this->findModel($menu_id);
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        $searchModel = new MenuSectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $menu_id);
        $dataProvider->query->andWhere(['menu_id'=>$menu_id]);

        if ($model->load(Yii::$app->request->post())) {
            $modelsMenuSection = MultipleModels::createMultiple(MenuSection::classname());
            MultipleModels::loadMultiple($modelsMenuSection, Yii::$app->request->post());
            // validate all models
            $valid = $model->validate();
            $valid = MultipleModels::validateMultiple($modelsMenuSection) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $model->save(false)) {
                        foreach ($modelsMenuSection as $modelMenuSection) {
                            $modelMenuSection->menu_id = $model->id;
                            if (!($flag = $modelMenuSection->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }
                    if ($flag) {
                        $transaction->commit();
                        return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $model->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $model->id]);
        } else {
            return $this->render('view', [
                'model' => $model,
                'place_id' => $place->id,
                'dataProvider' => $dataProvider,
                'modelsMenuSection' => (empty($modelsMenuSection)) ? [new MenuSection] : $modelsMenuSection
            ]);
        }
    }

    /**
     * Creates a new Menu model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($place_id)
    {
        $model = new Menu();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'place_id' => $place->id,
            ]);
        }
    }

    /**
     * Updates an existing Menu model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($place_id, $menu_id)
    {
        $model = $this->findModel($menu_id);
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'place_id' => $place->id,
            ]);
        }
    }

    /**
     * Deletes an existing Menu model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($menu_id, $place_id)
    {
        $this->findModel($menu_id)->delete();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        return $this->redirect(['index', 'place_id' => $place->id]);
    }

    /**
     * Finds the Menu model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Menu the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Menu::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
