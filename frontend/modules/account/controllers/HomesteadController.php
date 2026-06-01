<?php

namespace frontend\modules\account\controllers;

use common\models\Business;
use common\models\BusinessPhoto;
use common\models\BusinessPhone;
use common\models\CategoryUser;
use common\models\Video;
use Yii;
use common\models\City;
use common\models\CityDistrict;
use common\models\FileStorageItem;
use common\models\MetroStation;
use common\models\Neighbourhood;
use common\models\Homestead;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\sms\Phone;

/**
 * HomesteadController implements the CRUD actions for Homestead model.
 */
class HomesteadController extends Controller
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
     * Lists all Homestead models.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionIndex()
    {
        $this->layout = '/main-non-fluid';

        if(Yii::$app->user->id != null) {

            $homesteads = Homestead::find()
                ->where([
                    'business.client_id' => Yii::$app->user->identity->client->id,
                    'business.status' => [STATUS_ACTIVE, STATUS_INACTIVE]
                ])
                ->joinWith('business')
                ->all();

            return $this->render('index', [
                //'dataProvider' => $dataProvider,
                'homesteads' => $homesteads,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Displays a single Homestead model.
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
     * Creates a new Homestead model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionCreate()
    {
        $this->layout = '/main';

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
     * @throws NotFoundHttpException if user cannot be found
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->id != null) {
            $model = $this->findModel($id);
            $modelBusiness = Business::find()->where(['business_object_id' => $id, 'category_id' => Business::CATEGORY_HOMESTEAD])->one();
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
                    'metroStation' => $metroStations,
                    'modelVideo' => $modelVideo,
                ]);
            }
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }

    /**
     * Deletes an existing Homestead model.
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
        $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_HOMESTEAD, 'business_object_id' => $id])->one();

        if($modelBusiness->load(Yii::$app->request->post()) && $modelBusiness->save()){

            $categoryPath = 'homestead';
            $this->saveHomesteadPhoto($model->id, $categoryPath);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('photo', [
                'model' => $model,
                'modelBusiness' => $modelBusiness,
            ]);
        }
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

    //Сохраняет изображения объектов недвижимости в папку с соотетствующим homestead_id
    public function saveHomesteadPhoto($homesteadID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $homesteadID;
        $business = Business::find()->where(['business_object_id' => $homesteadID, 'category_id' => Business::CATEGORY_HOMESTEAD])->one();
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
