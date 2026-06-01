<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 16.10.2019
 * Time: 10:00
 */

namespace account\controllers;

use account\models\search\MetricPhoneClickSearch;
use common\models\Business;
use common\components\sms\Phone;
use common\models\BusinessPhone;
use common\models\BusinessPhoto;
use common\models\City;
use common\models\CityDistrict;
use common\models\Client;
use common\models\FileStorageItem;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\PlaceType;
use common\models\User;
use common\models\Video;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;
use account\models\Model;
use Yii;
use yii\base\Exception;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\helpers\Inflector;
use yii\helpers\VarDumper;
use yii\web\Controller;
use common\models\Category;
use yii\data\ActiveDataProvider;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

class MyAdsController extends Controller
{
    /**
     * @inheritdoc
     */

    public function actionIndex()
    {
        $this->layout = 'common';

        $client = Client::findOne(['user_id' => Yii::$app->user->id]);

        if (!isset($client->id)) {
            throw new HttpException(412, 'Клиент не найден, обратитесь в поддержку');
        }

        $ads = Business::find()
            ->where(['client_id' => $client->id])
            ->andWhere(['<>', 'status', STATUS_DELETED])
            ->orderBy('id')
            ->joinWith('businessPhotos')
            ->all();

        $categoriesIDs = ArrayHelper::getColumn($ads, 'category_id');
        $categories = Category::findAll($categoriesIDs);

        return $this->render('index', [
//            'advertisementDataProvider' => $advertisementDataProvider,
            'categories' => $categories,
            'ads' => $ads
        ]);
    }

    public function actionCreate($category_id = null)
    {
        if (Yii::$app->user->id == null) {
            throw new NotFoundHttpException('User not found.');
        }

        if ($category_id == null) {
             $categoryIcons = Category::getCategoryIcons();

             if (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {

                 return $this->render('add-ads-mobile', [
                     'categoryIcons' => $categoryIcons,
                 ]);
             }

             $categories = Category::find()->hasNoChildren()->all();

            return $this->render('add-ads', [
                'categoryIcons' => $categoryIcons,
                'categories' => $categories,
            ]);
        }

        $category = Category::findOne(['id' => $category_id]);
        $className = 'common\\models\\' . Inflector::classify($category->name_eng);
        $model = new $className;

        $ad = new Business();
        $ad->client_id = Yii::$app->user->identity->client->id;

        $post = Yii::$app->request->post();

        if (empty($post['Property']['metro_station_ids'][0])) {
            unset($post['Property']['metro_station_ids']);
        }

        /**
         * @var $businessPhones BusinessPhone[]
         */
        $businessPhones = [new BusinessPhone];

        if ($model->load($post) && $model->save()) {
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

            return $this->redirect(['photos', 'adID' => $model->business_id]);
        } else {
            $city_id = Yii::$app->request->get('city_id');
            $ad->city_id = $city_id;

            $coordinates = $this->getCoordinates($model);

            return $this->render('create', [
                    'model' => $model,
                    'businessPhones' => $businessPhones,
                    'city_id' => $city_id,
                    'category' => $category,
                    'ad' => $ad,
                    'modelBusinessPhone' => new BusinessPhone,
                    'cities' => City::find()->all(),
                    'modelVideo' => new Video,
                    'placeType' => placeType::find()->all(),
                    'textJSLat' => $coordinates['textJSLat'],
                    'textJSLng' => $coordinates['textJSLng']
                ]);
        }
    }

    public function actionUpdate($adID)
    {
        if (Yii::$app->user->id == null) {
            throw new NotFoundHttpException('User not found.');
        }

        $queryParams = Yii::$app->request->getQueryParams();

        $ad = Business::findOne([$adID]);
        $category = Category::findOne(['id' => $ad->category_id]);

        $model = $this->findModel($adID, $category);

        $businessPhones = BusinessPhone::findAll(['business_id' => $ad->id]);
        $businessPhones = !empty($businessPhones) ? $businessPhones : [new BusinessPhone()];

        if ($model->business->client_id !== Yii::$app->user->identity->client->id) {
            return $this->redirect(['index']);
        }

        $modelVideo = Video::findOne(['business_id' => $ad->id]);
        if (!$modelVideo) {
            $modelVideo = new Video();
        }

        $post = Yii::$app->request->post();
        if(Yii::$app->request->isPost) {
            if(isset($post['Video']['link']) && $post['Video']['link']) {
                $modelVideoNew = Video::findOne(['business_id' => $ad->id]);

                if ($modelVideoNew == null) {
                    $newVideo = new Video();
                    $newVideo->business_id = $ad->id;
                    $newVideo->link = $post['Video']['link'];
                    $newVideo->save();
                } else {
                    $modelVideoNew->updateAttributes([
                        'link' => $post['Video']['link'],
                    ]);
                }
            } else {
                $modelVideoNew = Video::findOne(['business_id' => $ad->id]);
                if($modelVideoNew != null) {
                    $modelVideoNew->delete();
                }
            }
        }

        $cityDistricts = CityDistrict::find()
            ->where(['city_id' => $ad->city_id])
            ->orderBy('name ASC')
            ->all();
        if (count($cityDistricts) > 0) {
            $cityDistricts = ArrayHelper::map($cityDistricts, 'id', 'name');
        } else {
            $cityDistricts = ['0' => '-'];
        }

        $neighbourhoods = Neighbourhood::find()
            ->where(['city_id' => $ad->city_id])
            ->orderBy('name ASC')
            ->all();
        if (count($neighbourhoods) > 0) {
            $neighbourhoods = ArrayHelper::map($neighbourhoods, 'id', 'name');
        } else {
            $neighbourhoods = ['0' => '-'];
        }

        if ($model->load($post) && $model->save()) {
            if ($ad->load(Yii::$app->request->post())) {
                $ad->save();
            }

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

            return $this->redirect(['photos', 'adID' => $model->business_id]);
        } else {

            $coordinates = $this->getCoordinates($model);

            return $this->render('update', [
                'ad' => $ad,
                'category' => $category,
                'model' => $model,
                'businessPhones' => $businessPhones,
                'cities' => City::find()->all(),
                'metroStation' => [],
                'cityDistricts' => $cityDistricts,
                'neighbourhoods' => $neighbourhoods,
                'metroStations' => [],
                'placeType' => placeType::find()->all(),
                'modelVideo' => $modelVideo,
                'textJSLat' => $coordinates['textJSLat'],
                'textJSLng' => $coordinates['textJSLng']
            ]);
        }
    }

    /**
     * Displays a single Property model.
     * @param integer $adID
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionView($adID)
    {
        if (Yii::$app->user->id != null) {
            $modelBusiness = Business::findOne(['id' => $adID]);
            $category = Category::findOne(['id' => $modelBusiness->category_id]);
            $categoryName = ucfirst($category->name_eng);
            $model = $this->findModel($adID, $category);

            if ($model->business->client_id != Yii::$app->user->identity->client->id) {
                $this->goHome();
            }

            return $this->render("../" . strtolower($categoryName) . "/view", [
                'model' => $model,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    public function actionDelete($adID)
    {
        if(Yii::$app->user->id != null) {
            $modelBusiness = Business::findOne(['id' => $adID]);
            $category = Category::findOne(['id' => $modelBusiness->category_id]);
            $model = $this->findModel($adID, $category);

            if ($model->business->client_id !== Yii::$app->user->identity->client->id) {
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

    public function actionStatistics($id)
    {
        $searchModel = new MetricPhoneClickSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->where(['property.id' => $id]);

        return $this->render('statistics', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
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

    protected function findModel($adID, $category)
    {
        $className = 'common\\models\\' . Inflector::classify($category->name_eng);
        $model = $className::findOne(['business_id' => $adID]);
        if ($model !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим property_id
    public function savePhotos($adID, $categoryPath, $business_category_id)
    {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $adID;
        $business = Business::find()->where(['business_object_id' => $adID, 'category_id' => $business_category_id])->one();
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
                    if (($photoPath['0'] == '1') || ($photoPath['0'] == $adID)) {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = $categoryPath . '/' . $adID . '/' . $photoPath['1'];
                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = $categoryPath . '/' . $adID . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id квартиры)
            if ( $adID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $adID;
                if (file_exists($oldDirectory)) {
                    FileHelper::removeDirectory($oldDirectory);
                }
            }
        } else { //Если в БД нет фото, удаляем пустую папку (id квартиры)
            if (file_exists($newPathDir)) {
                FileHelper::removeDirectory($newPathDir);
            }
        }
    }

    public function actionPhotos($adID)
    {
        $ad = Business::findOne(['id' => $adID]);

        if ($ad->load(Yii::$app->request->post()) && $ad->save()) {
            $this->savePhotos($ad->business_object_id, $ad->category->name_eng, $ad->category_id);
            return $this->redirect(['index']);
        } else {
            return $this->render('photos', [
               'ad' => $ad
            ]);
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