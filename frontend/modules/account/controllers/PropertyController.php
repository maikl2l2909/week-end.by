<?php

namespace frontend\modules\account\controllers;

use common\models\Business;
use common\models\BusinessPhoto;
use common\models\BusinessPhone;
use common\models\CategoryUser;
use common\models\MetricPhoneClick;
use common\models\Street;
use common\models\Video;
use Yii;
use common\models\City;
use common\models\CityDistrict;
use common\models\FileStorageItem;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\Property;
use yii\data\ActiveDataProvider;
use yii\imagine\Image;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;

/**
 * PropertyController implements the CRUD actions for Property model.
 */
class PropertyController extends Controller
{
    public $layout = 'common';
    //public $layout = 'common-bootstrap-4';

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
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionIndex()
    {
        $this->layout = '/main-non-fluid';

        if(Yii::$app->user->id != null) {

            if (isset(Yii::$app->user->identity->client->id)) {
                $properties =  Property::find()
                    ->where([
                        'business.client_id' => Yii::$app->user->identity->client->id,
                        'business.status' => [STATUS_ACTIVE, STATUS_INACTIVE]
                    ])
                    ->joinWith('business')
                    ->all();
            }

            return $this->render('index', [
                //'dataProvider' => $dataProvider,
                'properties' => $properties ?? [],
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Displays a single Property model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionView($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            if ($model->business->client_id != \Yii::$app->user->identity->client->id) {
                $this->goHome();
            }
            return $this->render('view', [
                'model' => $model,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Creates a new Property model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionCreate()
    {
        //$this->layout = '/main';
        $this->layout = '/main-non-fluid';

        if(Yii::$app->user->id != null) {
            $model = new Property();

            $post = Yii::$app->request->post();

            if (empty($post['Property']['metro_station_ids'][0])) {
                unset($post['Property']['metro_station_ids']);
            }

            if ($model->load($post) ) {
                $model->address = $model->street->name . ' ' . $model->house_number;
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                $city_id = Yii::$app->request->post('city_id');
                $modelBusiness = new Business();
                $modelBusiness->city_id = $city_id;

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
                    'modelBusiness' => $modelBusiness ?? new Business,
                    'modelBusinessPhone' => new BusinessPhone,
                    'cities' => City::find()->all(),
                    'neighbourhoods' => [],
                    'cityDistricts' => [],
                    'metroStations' => [],
                    'streetsData' => $streetsData ?? [],
                    'modelVideo' => new Video,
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
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->id != null) {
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

            if ($model->business->client_id != \Yii::$app->user->identity->client->id) {
                $this->goHome();
            }

            $neighbourhoods = [];
            $cityDistricts = [];
            $metroStations = [];
            $currentProperty = Property::find()
                ->where(['id' => $id])
                ->one();
            $cityDistr = CityDistrict::find()
                ->where(['city_id' => $currentProperty->business->city_id])
                ->orderBy('name ASC')
                ->all();
            $neighbourhoodsList = Neighbourhood::find()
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

            if (count($neighbourhoodsList) > 0) {
                foreach ($neighbourhoodsList as $neighbourhoodItem) {
                    $neighbourhoods[$neighbourhoodItem->id] = $neighbourhoodItem->name;
                }
            } else {
                $neighbourhoods[null] = '-';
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

                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                $streetsData = Street::find()
                    ->select(['name', 'id'])
                    ->where(['city_id' =>  $currentProperty->business->city_id, 'status' => Street::STATUS_ACTIVE])
                    ->indexBy('id')
                    ->orderBy('name')
                    ->column();

                return $this->render('update', [
                    'model' => $model,
                    'modelBusiness' => $modelBusiness,
                    'modelBusinessPhone' => $modelBusinessPhone,
                    'cities' => City::find()->all(),
                    'cityDistricts' => $cityDistricts,
                    'neighbourhoods' => $neighbourhoods,
                    'metroStations' => $metroStations,
                    'streetsData' => $streetsData,
                    'modelVideo' => $modelVideo,
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Deletes an existing Property model.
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
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_PROPERTY, 'business_object_id' => $id])->one();

        if($modelBusiness->load(Yii::$app->request->post()) && $modelBusiness->save()){

            $categoryPath = 'property';
            $this->savePropertyPhoto($model->id, $categoryPath);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('photo', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
            ]);
        }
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
        $cityDistricts = CityDistrict::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if (count($cityDistricts) > 0) {
            echo "<option value=''>Выберите адм. район</option>";
            foreach ($cityDistricts as $cityDistrict) {
                echo "<option value='" . $cityDistrict->id . "'>" . $cityDistrict->name . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
        }

    }

    public function actionListNeighbourhoods($id) {
        $neighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if (count($neighbourhoods) > 0) {
            echo "<option value=''>Выберите микрорайон</option>";
            foreach ($neighbourhoods as $neighbourhood) {
                echo "<option value='" . $neighbourhood->id . "'>" . $neighbourhood->name . "</option>";
            }
        } else {
            echo "<option value=''> - </option>";
        }
    }

    public function actionListMetroStations($id) {
        $metroStations = MetroStation::find()
            ->where(['city_id' => $id])
            ->orderBy('name ASC')
            ->all();
        if (count($metroStations) > 0) {
            echo "<option value=''>Выберите станцию метро</option>";
            foreach ($metroStations as $metroStation) {
                echo "<option value='" . $metroStation->id . "'>" . $metroStation->name . "</option>";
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
        if(count($photos) > 0) {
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
                    Image::frame($photoPath, 0, '000', 0)
                        ->rotate($photo->rotate, null)
                        ->save($photoPath);
                    FileHelper::removeDirectory(Yii::getAlias("@storage/cache/property/$propertyID"));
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
