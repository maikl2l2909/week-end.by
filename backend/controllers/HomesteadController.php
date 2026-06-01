<?php

namespace backend\controllers;

use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\BusinessPosition;
use common\models\CategoryUser;
use common\models\City;
use common\models\FileStorageItem;
use common\models\Video;
use Yii;
use common\models\Homestead;
use backend\models\search\Homestead as HomesteadSearch;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\components\sms\Phone;

/**
 * HomesteadController implements the CRUD actions for Homestead model.
 */
class HomesteadController extends Controller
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
     * Lists all Homestead models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HomesteadSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Homestead model.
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
     * Creates a new Homestead model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->id != null) {
            $model = new Homestead();

            $post = Yii::$app->request->post();

            if ($model->load($post) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'modelBusiness' => new Business(),
                    'modelBusinessPhone' => new BusinessPhone(),
                    'cities' => City::find()->all(),
                    'neighbourhoods' => [],
                    'cityDistricts' => [],
                    'metroStations' => [],
                    'modelVideo' => new Video(),
                    'positions' => [],
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Updates an existing Homestead model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_HOMESTEAD])->one();
        $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
        $modelVideo = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        if (!$modelBusinessPhone) {
            $modelBusinessPhone = new BusinessPhone();
        }
        if (!$modelVideo) {
            $modelVideo = new Video();
        }

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isPost) {
            foreach ($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['phone'] as $phoneId => $number) {
                $modelPhone = BusinessPhone::findOne(['id' => $phoneId, 'business_id' => $modelBusiness->id]);

                if ($modelPhone == null) {
                    $newBusinesPhone = new BusinessPhone();
                    $newBusinesPhone->business_id = $modelBusiness->id;
                    $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
                    $newBusinesPhone->save();
                    continue;
                }

                if ( empty($number) ) {
                    $modelPhone->delete();
                } else {
                    $modelPhone->updateAttributes([
                        'phone' => Phone::normalizeNumberBelarus($number),
                    ]);
                }
            }
            if ($post['Video']['link']) {
                $modelVideoNew = Video::findOne(['business_id' => $modelBusiness->id]);

                if ($modelVideoNew == null) {
                    $newVideo = new Video();
                    $newVideo->business_id = $modelBusiness->id;
                    $newVideo->link = $post['Video']['link'];
                    $newVideo->save();
                } else {
                    $modelVideoNew->updateAttributes([
                        'link' => $post['Video']['link'],
                    ]);
                }
            } else {
                $modelVideoNew = Video::findOne(['business_id' => $modelBusiness->id]);
                if($modelVideoNew != null) {
                    $modelVideoNew->delete();
                }
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($modelBusiness->load(Yii::$app->request->post())){
                $modelBusiness->save();
            }

            $categoryPath = 'homestead';
            $this->saveHomesteadPhoto($model->id, $categoryPath);

            //если заведение уже находилось на другой позиции, то убираем его
            $currentPosition = BusinessPosition::find()->where(['business_id' => $modelBusiness->id])->one();
            if ($currentPosition && ($currentPosition->type != $model->position)) {
                if ($currentPosition->next_price) {
                    $currentPosition->price = $currentPosition->next_price;
                    $currentPosition->next_price = null;
                    $currentPosition->business_id = null;
                    $currentPosition->save();
                } else {
                    $currentPosition->updateAttributes(['business_id' => null]);
                }
            }

            //добавляем заведение на позицию
            if ($model->position) {
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Homestead::BUSINESS_CATEGORY])->andWhere(['type' => $model->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $positions = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Homestead::BUSINESS_CATEGORY])->andWhere(['business_id' => null])->orWhere(['business_id' => $modelBusiness->id])->all();
            $positions = ArrayHelper::map($positions, 'type', 'type');

            return $this->render('update', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->active()->all(),
                'modelVideo' => $modelVideo,
                'positions' => $positions,
            ]);
        }
    }

    /**
     * Deletes an existing Homestead model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $model->business->updateAttributes([
            'status' => STATUS_DELETED,
        ]);

        return $this->redirect(['index']);
    }

    /**
     * Finds the Homestead model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Homestead the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Homestead::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionListPositions($id) {
        $countPositions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Homestead::BUSINESS_CATEGORY])
            ->count();
        $positions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Homestead::BUSINESS_CATEGORY])
            ->all();
        if ($countPositions > 0) {
            echo "<option value=''>Выберите позицию</option>";
            foreach ($positions as $position) {
                echo "<option value='" . $position->type . "'>" . $position->type . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
        }
    }

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим place_id
    public function saveHomesteadPhoto($homesteadID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $homesteadID;
        $business = Business::find()->where(['business_object_id' => $homesteadID, 'category_id' => Business::CATEGORY_PLACE])->one();
        $photos = BusinessPhoto::find()->where(['business_id' => $business->id])->all();
        //Фото есть в БД
        if(count($photos) > 0) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            foreach ($photos as $photo) {
                // Перенесём размеры изображения из таблицы FileStorageItem
                // Не самый хороший способ
                $storageImage = FileStorageItem::find()->where(['path' => $photo->path])->one();
                if ($storageImage) {
                    $photo->image_width = $storageImage->image_width;
                    $photo->image_height = $storageImage->image_height;
                    $photo->save();
                }
                //
                $oldPathPhoto = Yii::getAlias('@storage/web/source') . '/' . $photo['attributes']['path'];
                if (file_exists($oldPathPhoto)) {
                    $photoPath = explode(DIRECTORY_SEPARATOR, $photo['attributes']['path']);
                    //Копируем фотографии из временной папки 1 в папку с id квартиры
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $homesteadID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $homesteadID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $homesteadID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $homesteadID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $homesteadID;
                if (file_exists($oldDirectory)) {
                    FileHelper::removeDirectory($oldDirectory);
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
