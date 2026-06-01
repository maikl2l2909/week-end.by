<?php

namespace frontend\modules\account\controllers;

use backend\models\search\TableReservationSearch;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\CategoryUser;
use common\models\OpeningHours;
use common\models\PlaceType;
use common\models\MetroStation;
use common\models\TableReservation;
use common\models\Video;
use Yii;
use common\models\City;
use common\models\Place;
use frontend\modules\account\models\search\PlaceSearch;
use common\models\FileStorageItem;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;

/**
 * PlaceController implements the CRUD actions for Place model.
 */
class PlaceController extends Controller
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
     * Lists all Place models.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionIndex()
    {
        $this->layout = '/main-non-fluid';

        if(Yii::$app->user->id != null) {
            if (isset(Yii::$app->user->identity->client->id)) {
                $searchModel = new PlaceSearch();
                $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
                $dataProvider->query->where([
                    'business.client_id' => \Yii::$app->user->identity->client->id,
                    'business.status' => [STATUS_ACTIVE, STATUS_INACTIVE]
                ]);

                $places = $dataProvider->getModels();
            }

            return $this->render('index', [
                'places' => $places ?? []
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Displays a single Place model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Place model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionCreate()
    {
        $this->layout = '/main';

        if(Yii::$app->user->id != null) {
            $model = new Place();

            $post = Yii::$app->request->post();

            if (empty($post['Property']['metro_station_ids'][0])) {
                unset($post['Property']['metro_station_ids']);
            }

            if ($model->load($post) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'cities' => City::find()->all(),
                    'model' => $model,
                    'modelBusiness' => new Business(),
                    'modelBusinessPhone' => new BusinessPhone(),
                    'placeType' => placeType::find()->all(),
                    'cityNeighbourhoods' => [],
                    'cityDistricts' => [],
                    'metroStation' => [],
                    'modelVideo' => new Video(),
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Updates an existing Place model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_PLACE])->one();
            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
            $modelVideo = Video::find()->where(['business_id' => $modelBusiness->id])->one();
            if(!$modelBusinessPhone) {
                $modelBusinessPhone = new BusinessPhone();
            }
            if(!$modelVideo) {
                $modelVideo = new Video();
            }
            $metroStations = [];
            $metro = MetroStation::find()
                ->where(['city_id' => $modelBusiness->city_id])
                ->orderBy('name ASC')
                ->all();

            if (count($metro) > 0) {
                foreach ($metro as $metroStation) {
                    $metroStations[$metroStation->id] = $metroStation->name;

                }
            } else {
                $metroStations[null] = '-';
            }

            $post = Yii::$app->request->post();
            if(Yii::$app->request->isPost){

                foreach ($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['phone'] as $phoneId => $number) {
                    $m = BusinessPhone::findOne(['id' => $phoneId, 'business_id' => $modelBusiness->id, 'type' => BusinessPhone::PHONE]);

                    if ($m == null) {
                        $newBusinesPhone = new BusinessPhone();
                        $newBusinesPhone->business_id = $modelBusiness->id;
                        $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
                        $newBusinesPhone->type = BusinessPhone::PHONE;
                        $newBusinesPhone->save();
                        continue;
                    }

                    if ( empty($number) ) {
                        $m->delete();
                    } else {
                        $m->updateAttributes([
                            'phone' => Phone::normalizeNumberBelarus($number),
                        ]);
                    }
                }

                // viberPhone
                if (isset($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['viberPhone'])) {

                    $number = $post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['viberPhone'];
                    $modelPhone = BusinessPhone::findOne(['type' => BusinessPhone::VIBER, 'business_id' => $modelBusiness->id]);

                    if ($modelPhone == null) {
                        $newBusinesPhone = new BusinessPhone();
                        $newBusinesPhone->business_id = $modelBusiness->id;
                        $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
                        $newBusinesPhone->type = BusinessPhone::VIBER;
                        $newBusinesPhone->save();
                    } else {
                        if ( empty($number) ) {
                            $modelPhone->delete();
                        } else {
                            $modelPhone->updateAttributes([
                                'phone' => Phone::normalizeNumberBelarus($number),
                            ]);
                        }
                    }
                }

                // whatsAppPhone
                if (isset($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['whatsAppPhone'])) {

                    $number = $post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['whatsAppPhone'];
                    $modelPhone = BusinessPhone::findOne(['type' => BusinessPhone::WHATSAPP, 'business_id' => $modelBusiness->id]);

                    if ($modelPhone == null) {
                        $newBusinesPhone = new BusinessPhone();
                        $newBusinesPhone->business_id = $modelBusiness->id;
                        $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
                        $newBusinesPhone->type = BusinessPhone::WHATSAPP;
                        $newBusinesPhone->save();
                    } else {
                        if ( empty($number) ) {

                            $modelPhone->delete();
                        } else {
                            $modelPhone->updateAttributes([
                                'phone' => Phone::normalizeNumberBelarus($number),
                            ]);
                        }
                    }
                }

                if($post['Video']['link']) {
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
            if(isset($post) && !empty($post)){
                $post['Place']['opening_date'] = strtotime(Yii::$app->request->post()['Place']['opening_date']);
            }
            if ($model->load($post) && $model->save()) {
                if($modelBusiness->load(Yii::$app->request->post())){
                    $modelBusiness->save();
                }

                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'modelBusiness' => $modelBusiness,
                    'modelBusinessPhone' => $modelBusinessPhone,
                    'cities' => City::find()->all(),
                    'placeType' => placeType::find()->all(),
                    'metroStation' => $metroStations,
                    'modelVideo' => $modelVideo,
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Deletes an existing Place model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
                return $this->redirect(['index']);
            }
            
            $model->business->updateAttributes([
                'status' => STATUS_DELETED,
            ]);
            
            return $this->redirect(['index']);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Управление изображениями
     * @param integer $id
     * @return mixed
     */
    public function actionPhoto($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $id])->one();

        if($modelBusiness->load(Yii::$app->request->post()) && $modelBusiness->save()){

            $categoryPath = 'place';
            $this->savePlacePhoto($model->id, $categoryPath);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('photo', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
            ]);
        }
    }

    /**
     * Создаём или редактируем запись о рабочем времени заведения
     * @param integer $id
     * @return mixed
     */

    public function actionTime($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $id])->one();

        if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        $openingHoursModel = OpeningHours::findOne($modelBusiness->id);
        if ($openingHoursModel == null) {
            $openingHoursModel = new OpeningHours(['business_id' => $modelBusiness->id]);
        }

        if ($openingHoursModel->load(Yii::$app->request->post()) && $openingHoursModel->save()) {
            return $this->redirect(['view', 'id' => $id]);
        } else {
            return $this->render('openingHours', [
                'model' => $openingHoursModel,
                'name' => $model->name
            ]);
        }
    }

    /**
     * Finds the Place model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Place the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Place::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим property_id
    public function savePlacePhoto($placeID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $placeID;
        $business = Business::find()->where(['business_object_id' => $placeID, 'category_id' => Business::CATEGORY_PLACE])->one();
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $placeID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $placeID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $placeID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $placeID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $placeID;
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

    public function actionListMetroStations($id) {
        $countMetroStations = MetroStation::find()
            ->where(['city_id' => $id])
            ->count();
        $metroStations = MetroStation::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if ($countMetroStations > 0) {
            echo "<option value=''>Выберите станцию метро</option>";
            foreach ($metroStations as $metroStation) {
                echo "<option value='" . $metroStation->id . "'>" . $metroStation->name . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
        }
    }

    public function actionReservation($id)
    {
        $place = Place::find()->where(['id' => $id])->one();

        $searchModel = new TableReservationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);
        $dataProvider->setSort(['defaultOrder' => ['created_at' => SORT_DESC]]);

        return $this->render('reservation', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'place' => $place,
        ]);
    }
}

