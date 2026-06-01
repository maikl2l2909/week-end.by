<?php

namespace backend\controllers;

use common\helpers\Metric;
use common\models\BusinessPosition;
use common\models\MetricPhoneClick;
use common\models\MetricView;
use Yii;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\Stomatology;
use common\models\City;
use common\models\CityDistrict;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\OpeningHours;
use backend\models\search\StomatologySearch;
use common\models\FileStorageItem;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;
/**
 * StomatalogyController implements the CRUD actions for Stomatology model.
 */
class StomatologyController extends Controller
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
     * Lists all Stomatology models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StomatologySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Stomatology model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $metricViewsText = $this->getMetricViews($model);
        $metricPhoneClicks = $this->getMetricPhoneClicks($model);
        if(Yii::$app->request->isAjax){
            return json_encode(['from' => $metricViewsText, 'to' => $metricPhoneClicks]);
        }

        return $this->render('view', [
            'model' => $model,
            'metricViewsText' => $metricViewsText,
            'metricPhoneClicks' => $metricPhoneClicks,
        ]);
    }

    /**
     * Creates a new Stomatology model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Stomatology();
        $modelBusiness = new Business();
        $modelBusinessPhone = new BusinessPhone();

        $post = Yii::$app->request->post();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if($modelBusiness->load(Yii::$app->request->post())){
                $modelBusiness->category_id = Business::CATEGORY_STOMATOLOGY;
                $modelBusiness->business_object_id = $model->id;
                $modelBusiness->save();

                $model->updateAttributes(['business_id' => $modelBusiness->id]);
            }
            if($modelBusinessPhone->load($post)) {
                foreach($modelBusinessPhone['phone'] as $phone) {
                    if($phone != '') {
                        $modelBusinessPhone = new BusinessPhone();
                        $modelBusinessPhone->business_id = $modelBusiness->id;
                        $modelBusinessPhone->phone = Phone::normalizeNumberBelarus($phone);
                        $modelBusinessPhone->save();
                    }
                }
            }

            $categoryPath = 'stomatology';
            $this->saveStomatologyPhoto($model->id, $categoryPath);
            // Создаём запись со стандартным расписанием работы
            $openingHoursModel = new OpeningHours(['business_id' => $modelBusiness->id]);
            $openingHoursModel->save();

            if ($model->position) {
                $position = BusinessPosition::find()->where(['city_id' => $model->getBusiness()->one()->city_id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->andWhere(['type' => $model->position])->one();

                if ($position->unique == 1) {
                    $position->business_id = $model->getBusiness()->one()->id;
                    $position->save();
                }
            }
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->all(),
                'cityDistricts' => [],
                'cityNeighbourhoods' => [],
                'metroStations' => [],
                'positions' => [],
            ]);
        }
    }

    /**
     * Updates an existing Stomatology model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_STOMATOLOGY])->one();
        $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
        if(!$modelBusinessPhone) {
            $modelBusinessPhone = new BusinessPhone();
        }

        $post = Yii::$app->request->post();
        if(Yii::$app->request->isPost){
            foreach ($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['phone'] as $phoneId => $number) {
                $m = BusinessPhone::findOne(['id' => $phoneId, 'business_id' => $model->business_id]);

                if ($m == null) {
                    $newBusinesPhone = new BusinessPhone();
                    $newBusinesPhone->business_id = $modelBusiness->id;
                    $newBusinesPhone->phone = Phone::normalizeNumberBelarus($number);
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
        }
        $cityNeighbourhoods = [];
        $cityDistricts = [];
        $metroStations = [];
        $currentStomatology = Stomatology::find()
            ->where(['id' => $id])
            ->one();
        $cityDistr = CityDistrict::find()
            ->where(['city_id' => $currentStomatology->business->city_id])
            ->orderBy('name ASC')
            ->all();
        $neighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $currentStomatology->business->city_id])
            ->orderBy('name ASC')
            ->all();
        $metro = MetroStation::find()
            ->where(['city_id' => $currentStomatology->business->city_id])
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
        } else {
            $metroStations[null] = '-';
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if($modelBusiness->load(Yii::$app->request->post())){
                $modelBusiness->save();
            }

            $categoryPath = 'stomatology';
            $this->saveStomatologyPhoto($model->id, $categoryPath);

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
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->andWhere(['type' => $model->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $positions = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->andWhere(['business_id' => null])->orWhere(['business_id' => $modelBusiness->id])->all();
            $positions = ArrayHelper::map($positions, 'type', 'type');

            return $this->render('update', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
                'modelBusinessPhone' => $modelBusinessPhone,
                'cities' => City::find()->all(),
                'cityDistricts' => $cityDistricts,
                'cityNeighbourhoods' => $cityNeighbourhoods,
                'metroStations' => $metroStations,
                'positions' => $positions,
            ]);
        }
    }

    /**
     * Deletes an existing Stomatology model.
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
     * Создаём или редактируем запись о рабочем времени заведения
     * @param integer $id
     * @return mixed
     */

    public function actionTime($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_STOMATOLOGY, 'business_object_id' => $id])->one();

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

    public function actionMetric()
    {
        $searchModel = new StomatologySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['id' => SORT_DESC];
        $dataProvider->pagination->pageSize = 100;

        return $this->render('metric', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Finds the Stomatology model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Stomatology the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Stomatology::findOne($id)) !== null) {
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
            ->andWhere(['business_id' => null, 'category_id' => Stomatology::BUSINESS_CATEGORY])
            ->count();
        $positions = BusinessPosition::find()
            ->where(['city_id' => $id])
            ->andWhere(['business_id' => null, 'category_id' => Stomatology::BUSINESS_CATEGORY])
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

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим stomatology_id
    public function saveStomatologyPhoto($stomatologyID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $stomatologyID;
        $business = Business::find()->where(['business_object_id' => $stomatologyID, 'category_id' => Business::CATEGORY_STOMATOLOGY])->one();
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $stomatologyID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $stomatologyID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $stomatologyID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $stomatologyID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $stomatologyID;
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
