<?php

namespace backend\controllers;

use backend\models\search\MetricPlaceSearch;
use backend\models\search\TableReservationSearch;
use common\helpers\MetricForPlace;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\BusinessPosition;
use common\models\City;
use common\models\MetricPhoneClick;
use common\models\MetricView;
use common\models\MetroStation;
use common\models\OpeningHours;
use common\models\Place;
use common\models\FileStorageItem;
use backend\models\search\PlaceSearch;
use common\models\PlaceType;
use common\models\TableReservation;
use common\models\Video;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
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
    // Трейт для работы с логированием кликов/просмотров, показов номера телефона
    use MetricForPlace;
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
     */
    public function actionIndex()
    {
        $searchModel = new PlaceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Place model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        //Статистика
        $metricUniqueViewsText = $this->getMetricUniqueViews($model);
        $metricViewsText = $this->getMetricViews($model);
        $metricPhoneClicks = $this->getMetricPhoneClicks($model);
        if(Yii::$app->request->isAjax){
            return json_encode(['metricUniqueViewsText' => $metricUniqueViewsText, 'metricViewsText' => $metricViewsText, 'metricPhoneClicks' => $metricPhoneClicks]);
        }

        //Время работы
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PLACE, 'business_object_id' => $id])->one();
        $openingHoursModel = OpeningHours::findOne($modelBusiness->id);
        if ($openingHoursModel == null) {
            $openingHoursModel = new OpeningHours(['business_id' => $modelBusiness->id]);
        }

        //Заказы столиков
        $searchModel = new TableReservationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);
        $dataProvider->query->orderBy('created_at DESC');
        $reservModel = TableReservation::find()->where(['place_id' => $id])->all();

        if ($openingHoursModel->load(Yii::$app->request->post()) && $openingHoursModel->save()) {
            return $this->redirect(['view', 'id' => $id]);
        } else {
            return $this->render('view', [
                'model' => $model,
                'modelTime' => $openingHoursModel,
                'reservModel' => $reservModel,
                'name' => $model->name,
                'metricUniqueViewsText' => $metricUniqueViewsText,
                'metricViewsText' => $metricViewsText,
                'metricPhoneClicks' => $metricPhoneClicks,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }
    }

    /**
     * Creates a new Place model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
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
                    'positions' => [],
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
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_PLACE])->one();
        $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
        $modelVideo = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        $metroStations = [];
        $metro = MetroStation::find()
            ->where(['city_id' => $modelBusiness->city_id])
            ->orderBy('name ASC')
            ->all();

        if(!$modelBusinessPhone) {
            $modelBusinessPhone = new BusinessPhone();
        }
        if(!$modelVideo) {
            $modelVideo = new Video();
        }

        $post = Yii::$app->request->post();
        if(Yii::$app->request->isPost){

            foreach ($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['phone'] as $phoneId => $number) {
                $modelPhone = BusinessPhone::findOne(['id' => $phoneId, 'business_id' => $modelBusiness->id, 'type' => BusinessPhone::PHONE]);

                if ($modelPhone == null) {
                    $newBusinesPhone = new BusinessPhone();
                    $newBusinesPhone->business_id = $modelBusiness->id;
                    $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
                    $newBusinesPhone->type = BusinessPhone::PHONE;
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

            // viberPhone
            if (isset($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['viberPhone'])) {

                // Приходится заглушать Notice, здорово было бы пересмотреть следующую строку
                $number = @$post[$post['BusinessPhone'] ? 'BusinessPhone' : 'Business']['viberPhone'];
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
                // Приходится заглушать Notice, здорово было бы пересмотреть следующую строку
                $number = @$post[$post['BusinessPhone'] ? 'BusinessPhone' : 'Business']['whatsAppPhone'];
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

        if (count($metro) > 0) {
            foreach ($metro as $metroStation) {
                $metroStations[$metroStation->id] = $metroStation->name;

            }
        } else {
            $metroStations[null] = '-';
        }
        if ($model->load($post) && $model->save()) {
            if($modelBusiness->load(Yii::$app->request->post())){
                $modelBusiness->save();
            }
            
            $categoryPath = 'place';
            $this->savePlacePhoto($model->id, $categoryPath);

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
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Place::BUSINESS_CATEGORY])->andWhere(['type' => $model->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $positions = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Place::BUSINESS_CATEGORY])->andWhere(['business_id' => null])->orWhere(['business_id' => $modelBusiness->id])->all();
            $positions = ArrayHelper::map($positions, 'type', 'type');

            return $this->render('update', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->active()->all(),
                'metroStation' => $metroStations,
                'modelVideo' => $modelVideo,
                'positions' => $positions,
            ]);
        }
    }

    /**
     * Deletes an existing Place model.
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

    public function actionMetric()
    {
        $searchModel = new MetricPlaceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];
        $dataProvider->pagination->pageSize = 100;

        return $this->render('metric', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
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

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим place_id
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

    public function actionListPositions($id) {
        $countPositions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Place::BUSINESS_CATEGORY])
            ->count();
        $positions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Place::BUSINESS_CATEGORY])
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
}
