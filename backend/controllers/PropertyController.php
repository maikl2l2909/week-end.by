<?php

namespace backend\controllers;

use backend\models\search\MetricPhoneClickSearch;
use backend\models\search\MetricPropertySearch;
use backend\models\search\PeriodSearch;
use common\helpers\Metric;
use common\models\Business;
use common\models\BusinessPhoto;
use common\models\BusinessPhone;
use common\models\BusinessPosition;
use common\models\CategoryUser;
use common\models\MetricPhoneClick;
use common\models\MetricView;
use common\models\Street;
use common\models\Video;
use yii\imagine\Image;
use Yii;
use common\models\Property;
use common\models\City;
use common\models\CityDistrict;
use common\models\MetroStation;
use common\models\Neighbourhood;
use backend\models\search\PropertySearch;
use common\models\FileStorageItem;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;
use common\models\Complaint;
use account\models\Model;

/**
 * PropertyController implements the CRUD actions for Property model.
 */
class PropertyController extends Controller
{
    // Трейт для работы с логированием кликов/просмотров, показов номера телефона
    use Metric;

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
     * Lists all Property models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PropertySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Property model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $metricUniqueViewsText = $this->getMetricUniqueViews($model);
        $metricViewsText = $this->getMetricViews($model);
        $metricPhoneClicks = $this->getMetricPhoneClicks($model);

        if (Yii::$app->request->isAjax) {
            $uniqueMetricPhoneClicks = MetricPhoneClick::find()
                ->select('ip')
                ->where(['business_id' => $model->business_id])
                ->andWhere([
                    'between',
                    'created_at',
                    (new \DateTime(Yii::$app->request->queryParams['from']))->getTimestamp(),
                    (new \DateTime(Yii::$app->request->queryParams['to']))->getTimestamp()
                ])
                ->distinct()
                ->count();
        }
        $propertyComplaints = Complaint::getPropertyComplaints();
        $complaintsList = Complaint::getComplaintsList($model->business_id);
    
        if (Yii::$app->request->isAjax) {
            return json_encode([
                'metricUniqueViewsText' => $metricUniqueViewsText,
                'metricViewsText' => $metricViewsText,
                'metricPhoneClicks' => $metricPhoneClicks,
                'uniqueMetricPhoneClicks' => $uniqueMetricPhoneClicks ?? null,
            ]);
        }

        $searchModel = new PeriodSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['business_id' => $model->business_id])->orderBy(['start_date' => SORT_DESC]);

        $searchModelPhoneClick = new MetricPhoneClickSearch();
        $dataProviderPhoneClick = $searchModelPhoneClick->search(Yii::$app->request->queryParams);
        $dataProviderPhoneClick->query->andWhere(['property.id' => $id]);

        return $this->render('view', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'metricUniqueViewsText' => $metricUniqueViewsText,
            'metricViewsText' => $metricViewsText,
            'metricPhoneClicks' => $metricPhoneClicks,
    
            // Complaints
            'propertyComplaints' => $propertyComplaints,
            'complaintsList' => $complaintsList,

            // Клики на кнопку "показать номер"
            'searchModelPhoneClick' => $searchModelPhoneClick,
            'dataProviderPhoneClick' => $dataProviderPhoneClick,
        ]);
    }

    /**
     * Creates a new Property model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->id != null) {
            $model = new Property();

            $post = Yii::$app->request->post();

            if (empty($post['Property']['metro_station_ids'][0])) {
                unset($post['Property']['metro_station_ids']);
            }

            $businessPhones = [new BusinessPhone];

            if ($model->load($post)) {
                $model->address = $model->street->name . ' ' . $model->house_number;
                $model->save();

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

                $categoryPath = 'property';
                $this->savePropertyPhoto($model->id, $categoryPath);

                return $this->redirect(['view', 'id' => $model->id]);
            } else {

                $city_id = Yii::$app->request->post('city_id');

                if($city_id) {
                    $streetsData = Street::find()
                        ->select(['name', 'id'])
                        ->where(['city_id' => $city_id, 'status' => Street::STATUS_ACTIVE])
                        ->indexBy('id')
                        ->orderBy('name')
                        ->column();
                }

                return $this->render('create', [
                    'model' => $model,
                    'modelBusiness' => new Business,
                    'modelBusinessPhone' => new BusinessPhone,
                    'cities' => City::find()->all(),
                    'cityDistricts' => [],
                    'cityNeighbourhoods' => [],
                    'metroStations' => [],
                    'modelVideo' => new Video,
                    'positions' => [],
                    'streetsData' => $streetsData ?? [],
                    'businessPhones' => $businessPhones,
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Updates an existing Property model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id = null)
    {
        if (Yii::$app->request->post() && $id == null) {
            $id = Yii::$app->request->post('id');
        }
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_PROPERTY])->one();
        $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
        $modelVideo = Video::find()->where(['business_id' => $modelBusiness->id])->one();

        if(!$modelBusinessPhone) {
            $modelBusinessPhone = new BusinessPhone();
        }
        if(!$modelVideo) {
            $modelVideo = new Video();
        }

        $post = Yii::$app->request->post();

        $businessPhones = BusinessPhone::findAll(['business_id' => $modelBusiness->id]);
        $businessPhones = !empty($businessPhones) ? $businessPhones : [new BusinessPhone()];

        if(Yii::$app->request->isPjax) {

            $city_id = Yii::$app->request->post('city_id');

            $streetsData = Street::find()
                ->select(['name', 'id'])
                ->where(['city_id' => $city_id, 'status' => Street::STATUS_ACTIVE])
                ->indexBy('id')
                ->orderBy('name')
                ->column();

            return $this->render('update', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->all(),
                'cityDistricts' => $cityDistricts ?? [],
                'cityNeighbourhoods' => $cityNeighbourhoods ?? [],
                'metroStations' => $metroStations ?? [],
                'modelVideo' => $modelVideo,
                'positions' => $positions ?? [],
                'streetsData' => $streetsData ?? [],
                'businessPhones' => $businessPhones,
            ]);
        }

        if(Yii::$app->request->isPost){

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
        $cityNeighbourhoods = [];
        $cityDistricts = [];
        $metroStations = [];
        $currentProperty = Property::find()
            ->where(['id' => $id])
            ->one();
        $cityDistr = CityDistrict::find()
            ->where(['city_id' => $currentProperty->business->city_id])
            ->orderBy('name ASC')
            ->all();
        $neighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $currentProperty->business->city_id])
            ->orderBy('name ASC')
            ->all();
        $metro = MetroStation::find()
            ->where(['city_id' => $currentProperty->business->city_id])
            ->orderBy('name ASC')
            ->all();

        if (count($cityDistr) > 0) {
            foreach ($cityDistr as $cityDistrict) {
                $cityDistricts[$cityDistrict->id] = $cityDistrict->name;
            }
        } else {
            $cityDistrict[null] = '-';
        }

        if (count($neighbourhoods) > 0) {
            foreach ($neighbourhoods as $neighbourhood) {
                $cityNeighbourhoods[$neighbourhood->id] = $neighbourhood->name;
            }
        } else {
            $cityNeighbourhoods[null] = '-';
        }

        if (count($metro) > 0) {
            foreach ($metro as $metroStation) {
                $metroStations[$metroStation->id] = $metroStation->name;
            }
        }

        if (isset($post['Business']['status']) && isset($post['Business']['city_id'])) {
            $post['Property']['status'] = $post['Business']['status'];
            $post['Property']['city_id'] = $post['Business']['city_id'];
        }

        if ($model->load($post)) {
            if ($model->house_number) {
                $model->address = $model->street->name . ' ' . $model->house_number;
            }
            $model->save();
            if ($modelBusiness->load($post)){
                $modelBusiness->save();
            }

            $categoryPath = 'property';
            $this->savePropertyPhoto($model->id, $categoryPath);

            //если квартира уже находилась на другой позиции, то убираем её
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

            //добавляем квартиру на позицию
            if ($model->position) {
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Property::BUSINESS_CATEGORY])->andWhere(['type' => $model->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }


            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $positions = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Property::BUSINESS_CATEGORY])->andWhere(['business_id' => null])->orWhere(['business_id' => $modelBusiness->id])->all();
            $positions = ArrayHelper::map($positions, 'type', 'type');

            $streetsData = Street::find()
                ->select(['name', 'id'])
                ->where(['city_id' => $currentProperty->business->city_id, 'status' => Street::STATUS_ACTIVE])
                ->indexBy('id')
                ->orderBy('name')
                ->column();

            return $this->render('update', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->all(),
                'cityDistricts' => $cityDistricts,
                'cityNeighbourhoods' => $cityNeighbourhoods,
                'metroStations' => $metroStations,
                'modelVideo' => $modelVideo,
                'positions' => $positions,
                'streetsData' => $streetsData ?? [],
                'businessPhones' => $businessPhones,
            ]);
        }
    }

    /**
     * Deletes an existing Property model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        //$this->findModel($id)->delete();

        $model = $this->findModel($id);

        $model->business->updateAttributes([
            'status' => STATUS_DELETED,
        ]);

        return $this->redirect(['index']);
    }

    public function actionMetric()
    {
        $searchModel = new MetricPropertySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];
        $dataProvider->pagination->pageSize = 100;

        return $this->render('metric', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Finds the Property model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Property the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Property::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionListCityDistricts($id) {
        $countCityDistricts = CityDistrict::find()
            ->where(['city_id' => $id])
            ->count();
        $cityDistricts = CityDistrict::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if ($countCityDistricts > 0) {
            echo "<option value=''>Выберите адм. район</option>";
            foreach ($cityDistricts as $cityDistrict) {
                echo "<option value='" . $cityDistrict->id . "'>" . $cityDistrict->name . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
        }

    }

    public function actionListNeighbourhoods($id) {
        $countNeighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $id])
            ->count();
        $neighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if ($countNeighbourhoods > 0) {
            echo "<option value=''>Выберите микрорайон</option>";
            foreach ($neighbourhoods as $neighbourhood) {
                echo "<option value='" . $neighbourhood->id . "'>" . $neighbourhood->name . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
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
            ->andWhere(['business_id' => null, 'category_id' => Property::BUSINESS_CATEGORY])
            ->count();
        $positions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Property::BUSINESS_CATEGORY])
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

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим property_id
    public function savePropertyPhoto($propertyID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $propertyID;
        $business = Business::find()->where(['business_object_id' => $propertyID, 'category_id' => Business::CATEGORY_PROPERTY])->one();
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $propertyID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $propertyID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $propertyID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $propertyID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $propertyID;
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
