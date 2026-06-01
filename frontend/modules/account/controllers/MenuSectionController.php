<?php

namespace frontend\modules\account\controllers;

use common\models\Menu;
use common\models\Place;
use frontend\modules\account\models\search\MenuItemSearch;
use Yii;
use common\models\MenuItem;
use common\models\MenuSection;
use common\models\MultipleModels;
use common\models\FileStorageItem;
use frontend\modules\account\models\search\MenuSectionSearch;
use yii\base\Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;

/**
 * MenuSectionController implements the CRUD actions for MenuSection model.
 */
class MenuSectionController extends Controller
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
     * Lists all MenuSection models.
     * @return mixed
     */
    public function actionIndex($place_id, $menu_id)
    {
        $searchModel = new MenuSectionSearch();
        $place = Place::find()->where(['id' => $place_id])->one();
        $menu = Menu::find()->where(['place_id' => $place->id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $menu->id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'place_id' => $place->id,
            'menu_id' => $menu->id,
        ]);
    }

    /**
     * Displays a single MenuSection model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($place_id, $menu_id, $menu_section_id)
    {
        $model = $this->findModel($menu_section_id);
        $searchModel = new MenuItemSearch();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $menu_section_id);
        $dataProvider->query->andWhere(['menu_section_id'=>$menu_section_id]);
        
        if ($model->load(Yii::$app->request->post())) {
            $modelsMenuItem = MultipleModels::createMultiple(MenuItem::classname());
            MultipleModels::loadMultiple($modelsMenuItem, Yii::$app->request->post());
            // validate all models
            $valid = $model->validate();
            $valid = MultipleModels::validateMultiple($modelsMenuItem) && $valid;

            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $model->save(false)) {
                        foreach ($modelsMenuItem as $modelMenuItem) {
                            $modelMenuItem->menu_section_id = $model->id;
                            if (!($flag = $modelMenuItem->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }
                    if ($flag) {
                        $transaction->commit();
                        if (isset($modelsMenuItem[0]->photo['path'])) {
                            $this->saveMenuPhoto($place, $modelsMenuItem[0]->photo['path']);
                        }
                        return $this->redirect(['view', 'place_id' => $place_id, 'menu_id' => $menu_id, 'menu_section_id' => $model->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
            return $this->redirect(['view', 'place_id' => $place_id, 'menu_id' => $menu_id, 'menu_section_id' => $model->id]);
        } else {
            return $this->render('view', [
                'model' => $model,
                'dataProvider' => $dataProvider,
                'modelsMenuItem' => (empty($modelsMenuItem)) ? [new MenuItem] : $modelsMenuItem
            ]);
        }
    }

    /**
     * Creates a new MenuSection model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($place_id, $menu_id)
    {
        $model = new MenuSection();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $menu_id, 'menu_section_id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'place_id' => $place->id,
            ]);
        }
    }

    /**
     * Updates an existing MenuSection model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($place_id, $menu_id, $menu_section_id)
    {
        $model = $this->findModel($menu_section_id);
        $place = Place::find()->where(['id' => $place_id])->one();

        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'place_id' => $place->id, 'menu_id' => $menu_id, 'menu_section_id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing MenuSection model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($place_id, $menu_id, $menu_section_id)
    {
        $this->findModel($menu_section_id)->delete();
        $place = Place::find()->where(['id' => $place_id])->one();
        if ($place->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        return $this->redirect(['index', 'place_id' => $place->id, 'menu_id' => $menu_id]);
    }

    /**
     * Finds the MenuSection model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return MenuSection the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = MenuSection::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //Сохраняет изображения блюд в папку menu с соотетствующим place_id
    public function saveMenuPhoto($place, $placePhoto) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source'). '/menu/' . $place->id;
        //Фото есть в БД
        if(isset($placePhoto) && !empty($placePhoto)) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            $oldPathPhoto = Yii::getAlias('@storage/web/source') . '/' . $placePhoto;
            if (file_exists($oldPathPhoto)) {
                $photoPath = explode("/", $placePhoto);
                //Копируем фотографии из временной папки 1 в папку с id ресторана
                if (($photoPath['0'] == '1') || ($photoPath['0'] == $place->id)) {
                    $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);

                    //Изменяем запись в БД об изображениии
                    if($copyStatus) {
                        $oldPath = $placePhoto;
                        $menuItem = MenuItem::find()->where(['photo_path' => $placePhoto])->one();
                        $menuItem->photo['path'] = 'menu/' . $place->id . '/' . $photoPath['1'];
                        $menuItem->save();
                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                        $fileStorageItem->path = 'menu/' . $place->id . '/' . $photoPath['1'];
                        $fileStorageItem->save();
                    }
                }
            }
        } else {
            //Если в БД нет фото, удаляем пустую папку (id квартиры)
            if (file_exists($newPathDir)) {
                FileHelper::removeDirectory($newPathDir);
            }
        }
    }
}
