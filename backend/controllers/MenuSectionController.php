<?php

namespace backend\controllers;

use backend\models\search\MenuItemSearch;
use backend\widgets\Menu;
use common\models\Place;
use Yii;
use common\models\MenuItem;
use common\models\MenuSection;
use common\models\MultipleModels;
use backend\models\search\MenuSectionSearch;
use common\models\FileStorageItem;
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
    public function actionIndex()
    {
        $searchModel = new MenuSectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single MenuSection model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $searchModel = new MenuItemSearch();
        $menuSection = MenuSection::find()->where(['id' => $id])->one();
        $menu = \common\models\Menu::find()->where(['id' => $menuSection->menu_id])->one();
        $place = Place::find()->where(['id' => $menu->place_id])->one();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['menu_section_id'=>$id]);
        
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
                        if (isset($modelsMenuItem[0]->photo['path']) && !empty($modelsMenuItem[0]->photo['path'])) {
                            $this->saveMenuPhoto($place, $modelsMenuItem[0]->photo['path']);
                        }
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
            return $this->redirect(['view', 'id' => $model->id]);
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
    public function actionCreate()
    {
        $model = new MenuSection();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing MenuSection model.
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
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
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
                $photoPath = explode(DIRECTORY_SEPARATOR, $placePhoto);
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
