<?php

namespace backend\controllers;

use account\models\Model;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\City;
use common\models\CityDistrict;
use common\models\FileStorageItem;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\Street;
use trntv\glide\components\Glide;
use Yii;
use yii\helpers\ArrayHelper;
use yii\imagine\Image;
use common\models\LongTermRental;
use backend\models\search\LongTermRentalSearch;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * LongTermRentalController implements the CRUD actions for LongTermRental model.
 */
class LongTermRentalController extends Controller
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
     * Lists all LongTermRental models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new LongTermRentalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single LongTermRental model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $metroStationsNames = $model->subwayStations ? ArrayHelper::getColumn($model->subwayStations, 'name') : [];

        return $this->render('view', [
            'model' => $model,
            'metroStationsNames' => $metroStationsNames,
        ]);
    }

    /**
     * Creates a new LongTermRental model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new LongTermRental();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            // валидация телефонов и сохранение
            $businessPhones = Model::createMultiple(BusinessPhone::class);

            if (Model::loadMultiple($businessPhones, \Yii::$app->request->post())) {
                foreach ($businessPhones as $businessPhone) {
                    $businessPhone->business_id = $model->business_id;
                }
                if (Model::validateMultiple($businessPhones)) {
                    foreach ($businessPhones as $businessPhone) {
                        $businessPhone->save();
                    }
                }
            }

            $categoryPath = 'long-term-rental';
            $this->saveLongTermRentalPhoto($model->id, $categoryPath);

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $city_id = Yii::$app->request->post('city_id');
            if($city_id) {
                $streetsData = Street::getAllByCityId($city_id);
                $cityDistricts = CityDistrict::getAllByCityId($city_id);
                $neighbourhoods = Neighbourhood::getAllByCityId($city_id);
                $metroStations = MetroStation::getAllByCityId($city_id);
            }

            $coordinates = $this->getCoordinates($model);

            $businessPhones = [new BusinessPhone];

            return $this->render('create', [
                'model' => $model,
                'modelBusiness' => new Business,
                'modelBusinessPhone' => new BusinessPhone,
                'cities' => City::find()->all(),
                'cityDistricts' => $cityDistricts ?? [],
                'cityNeighbourhoods' => $neighbourhoods ?? [],
                'streetsData' => $streetsData ?? [],
                'metroStations' => $metroStations ?? [],
                'textJSLat' => $coordinates['textJSLat'],
                'textJSLng' => $coordinates['textJSLng'],
                'businessPhones' => $businessPhones,
            ]);
        }
    }

    /**
     * Updates an existing LongTermRental model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $ad = Business::findOne(['business_object_id' => $id, 'category_id' => Business::CATEGORY_LONG_TERM_RENTAL]);
        $model = $this->findModel($id);
        $post = Yii::$app->request->post();
        $longTermRental = LongTermRental::findOne($id);

        $streetsData = Street::getAllByCityId($ad->city_id);
        $cityDistricts = CityDistrict::getAllByCityId($ad->city_id);
        $neighbourhoods = Neighbourhood::getAllByCityId($ad->city_id);
        $metroStations = MetroStation::getAllByCityId($ad->city_id);

        $businessPhones = BusinessPhone::findAll(['business_id' => $ad->id]);
        $businessPhones = !empty($businessPhones) ? $businessPhones : [new BusinessPhone()];

        if ($model->load(Yii::$app->request->post())) {

            /* ----------------- сохранение номеров телефонов ------------------------------------------*/
            $oldBusinessPhoneIDs = ArrayHelper::map($businessPhones, 'id', 'id');
            $businessPhones = Model::createMultiple(BusinessPhone::class, $businessPhones);
            Model::loadMultiple($businessPhones, Yii::$app->request->post());
            $deletedBusinessPhoneIDs = array_diff($oldBusinessPhoneIDs, array_filter(ArrayHelper::map($businessPhones, 'id', 'id')));

            if (!empty($deletedBusinessPhoneIDs)) {
                BusinessPhone::deleteAll(['id' => $deletedBusinessPhoneIDs]);
            }

            /**
             * @var $businessPhones BusinessPhone[]
             */
            foreach ($businessPhones as $businessPhone) {
                $businessPhone->business_id = $model->business_id;
            }
            if (Model::validateMultiple($businessPhones)) {
                foreach ($businessPhones as $businessPhone) {
                    $businessPhone->save();
                }
            }
            /* ----------------- конец сохранения номеров телефонов ----------------------------------------*/

            $model->save();
            $categoryPath = 'long-term-rental';
            if ($ad->load($post)){
                $ad->save();
            }
            $this->saveLongTermRentalPhoto($model->id, $categoryPath);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $city_id = Yii::$app->request->post('city_id');
            if($city_id) {
                $streetsData = Street::getAllByCityId($city_id);
                $cityDistricts = CityDistrict::getAllByCityId($city_id);
                $neighbourhoods = Neighbourhood::getAllByCityId($city_id);
                $metroStations = MetroStation::getAllByCityId($city_id);
            }

            $coordinates = $this->getCoordinates($model);

            return $this->render('update', [
                'model' => $model,
                'modelBusiness'=>$ad,
                'longTermRentalProperty' => $longTermRental,
                'cities' => City::find()->all(),
                'cityDistricts' => $cityDistricts,
                'cityNeighbourhoods' => $neighbourhoods,
                'streetsData' => $streetsData ?? [],
                'textJSLat' => $coordinates['textJSLat'],
                'textJSLng' => $coordinates['textJSLng'],
                'metroStations' => $metroStations ?? [],
                'businessPhones' => $businessPhones,
            ]);
        }
    }

    /**
     * Deletes an existing LongTermRental model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $modelLongTermRental = $this->findModel($id);
        $modelBusiness = $modelLongTermRental->business;
        $modelBusiness->updateAttributes(['status' => STATUS_DELETED]);

        return $this->redirect(['index']);
    }

    /**
     * Finds the LongTermRental model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return LongTermRental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LongTermRental::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function saveLongTermRentalPhoto($longTermRentalID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $longTermRentalID;
        $business = Business::find()->where(['business_object_id' => $longTermRentalID, 'category_id' => Business::CATEGORY_LONG_TERM_RENTAL])->one();
        $photos = BusinessPhoto::find()->where(['business_id' => $business->id])->all();
        //Фото есть в БД
        if (count($photos) > 0) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            foreach ($photos as $key => $photo) {
                // Вращение изображения
                $photo->rotate = isset(Yii::$app->request->post()['Business']['photos'][$key]['rotate']) ?
                    (int)Yii::$app->request->post()['Business']['photos'][$key]['rotate'] :
                    0;
                if ($photo->rotate != 0) {
                    $photoPath = Yii::getAlias("@storage/web/source/" . Yii::$app->request->post()['Business']['photos'][$key]['path']);
                    if (Yii::$app->glide->getCache()->has(Yii::$app->request->post()['Business']['photos'][$key]['path'])) {
                        Yii::$app->glide->getCache()->deleteDir(Yii::$app->request->post()['Business']['photos'][$key]['path']);
                    }
                    Image::frame($photoPath, 0, '000', 0)
                        ->rotate($photo->rotate, null)
                        ->save($photoPath);
                }
                //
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $longTermRentalID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $longTermRentalID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $longTermRentalID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $longTermRentalID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $longTermRentalID;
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

    protected function getCoordinates($model)
    {
        $coordinates = [];
        if($model->lat > 0 && $model->lng > 0) {
            $coordinates['textJSLat'] = $model->lat;
            $coordinates['textJSLng'] = $model->lng;
        } else {
            $coordinates['textJSLat'] = 53.9045397;
            $coordinates['textJSLng'] = 27.5615244;
        }

        return $coordinates;
    }
}
