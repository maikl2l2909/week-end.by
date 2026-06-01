<?php

namespace backend\controllers;

use common\models\Business;
use common\models\BusinessPhoto;
use common\models\Category;
use common\models\City;
use common\models\FileStorageItem;
use common\models\Video;
use Yii;
use common\models\Hotel;
use backend\models\search\HotelSearch;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * HotelController implements the CRUD actions for Hotel model.
 */
class HotelController extends Controller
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
     * Lists all Hotel models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HotelSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Hotel model.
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
     * Creates a new Hotel model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $hotel = new Hotel();
        $business = new Business();
        //$video = new Video();

        $post = Yii::$app->request->post();

        if ($hotel->load($post) && $hotel->save()) {
            if ($business->load($post)) {
                $business->business_object_id = $hotel->id;
                $business->category_id = $hotel->categoryID;
                $business->save();
                $hotel->updateAttributes(['business_id' => $business->id]);
            }

            /*if ($video->load($post) && $video->validate()) {

            }*/

            return $this->redirect(['view', 'id' => $hotel->id]);
        } else {
            return $this->render('create', [
                'model' => $hotel,
                'business' => $business,
                'videoModel' => $video,
                'cities' => City::find()->all(),
                'cityDistricts' => [],
                'cityNeighbourhoods' => [],
                'metroStations' => [],
                'positions' => [],
            ]);
        }
    }

    /**
     * Updates an existing Hotel model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $hotel = $this->findModel($id);
        $business = $hotel->business;

        $post = Yii::$app->request->post();
        if ($hotel->load($post) && $hotel->save() && $business->load($post) && $business->save()) {
            $this->savePhotos($hotel->id, $hotel->business->category->name_eng);

            return $this->redirect(['view', 'id' => $hotel->id]);
        } else {
            return $this->render('update', [
                'model' => $hotel,
                'business' => $business,
            ]);
        }
    }

    /**
     * Deletes an existing Hotel model.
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
     * Finds the Hotel model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Hotel the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Hotel::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    /**
     * Сохраняет изображения объектов недвижимости в папку с соотетствующим place_id
     * @param integer $hotelID
     * @param string $categoryPath
     */
    public function savePhotos($hotelID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $hotelID;
        $business = Business::find()
            ->where([
                'business_object_id' => $hotelID,
                'category_id' => $this->findModel($hotelID)->business->category_id])
            ->one();
        $photos = BusinessPhoto::find()->where(['business_id' => $business->id])->all();
        //Фото есть в БД
        if (count($photos) > 0) {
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $hotelID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $hotelID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $hotelID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $hotelID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $hotelID;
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
