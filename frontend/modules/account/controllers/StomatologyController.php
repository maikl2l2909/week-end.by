<?php

namespace frontend\modules\account\controllers;

use common\models\Business;
use common\models\BusinessPhoto;
use common\models\BusinessPhone;
use common\models\CategoryUser;
use Yii;
use common\models\Stomatology;
use common\models\OpeningHours;
use common\models\FileStorageItem;
use common\models\City;
use common\models\CityDistrict;
use common\models\MetroStation;
use common\models\Neighbourhood;
use frontend\modules\account\models\search\StomatologySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;

/**
 * StomatologyController implements the CRUD actions for Stomatology model.
 */
class StomatologyController extends Controller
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
     * Lists all Stomatology models.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionIndex()
    {
        $this->layout = '/main-non-fluid';
        if(Yii::$app->user->id != null) {
            $searchModel = new StomatologySearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $dataProvider->query->where([
                'business.client_id' => \Yii::$app->user->identity->client->id,
                'business.status' => [STATUS_ACTIVE, STATUS_INACTIVE]
            ]);

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Displays a single Stomatology model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionView($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
                return $this->redirect(['index']);
            }

            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Creates a new Stomatology model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionCreate()
    {
        $this->layout = '/main';
        if(Yii::$app->user->id != null) {
            $model = new Stomatology();
            $modelBusiness = new Business();
            $modelBusinessPhone = new BusinessPhone();
            $modelBusiness->client_id = \Yii::$app->user->identity->client->id;

            $post = Yii::$app->request->post();

            if ($model->load($post) && $model->save()) {

                if (!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => Business::CATEGORY_STOMATOLOGY])->one()) {
                    $categoryUser = new CategoryUser();
                    $categoryUser->user_id = Yii::$app->user->id;
                    $categoryUser->category_id = Business::CATEGORY_STOMATOLOGY;
                    $categoryUser->save();
                }

                $modelBusiness->load($post);
                $modelBusiness->category_id = Business::CATEGORY_STOMATOLOGY;
                $modelBusiness->business_object_id = $model->id;
                $modelBusiness->save();

                $model->updateAttributes(['business_id' => $modelBusiness->id]);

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

                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'modelBusiness' => $modelBusiness,
                    'modelBusinessPhone' => $modelBusinessPhone,
                    'cities' => City::find()->all(),
                    'neighbourhoods' => [],
                    'cityDistricts' => [],
                    'metroStations' => [],
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Updates an existing Stomatology model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_STOMATOLOGY])->one();
            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
            if(!$modelBusinessPhone) {
                $modelBusinessPhone = new BusinessPhone();
            }

            $post = Yii::$app->request->post();
            if(Yii::$app->request->isPost){
                foreach ($post[isset($post['BusinessPhone']) ? 'BusinessPhone' : 'Business']['phone'] as $phoneId => $number) {
                    $m = BusinessPhone::findOne(['id' => $phoneId, 'business_id' => $modelBusiness->id]);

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
            if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
                return $this->redirect(['index']);
            }

            $neighbourhoods = [];
            $cityDistricts = [];
            $metroStations = [];
            $currentProperty = Stomatology::find()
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
                return $this->render('update', [
                    'model' => $model,
                    'modelBusiness' => $modelBusiness,
                    'modelBusinessPhone' => $modelBusinessPhone,
                    'cities' => City::find()->all(),
                    'cityDistricts' => $cityDistricts,
                    'neighbourhoods' => $neighbourhoods,
                    'metroStations' => $metroStations,
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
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

        if ($model->business->client_id !== \Yii::$app->user->identity->client->id) {	// Проверяем принадлежит ли объявление текущему клиенту
            return $this->redirect(['index']);
        }
        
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

    /**
     * Управление изображениями
     * @param integer $id
     * @return mixed
     */
    public function actionPhoto($id)
    {
        $model = $this->findModel($id);
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_STOMATOLOGY, 'business_object_id' => $id])->one();

        if($modelBusiness->load(Yii::$app->request->post()) && $modelBusiness->save()){

            $categoryPath = 'property';
            $this->saveStomatologyPhoto($model->id, $categoryPath);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('photo', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
            ]);
        }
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
