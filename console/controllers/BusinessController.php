<?php

namespace console\controllers;

use common\models\BusinessPhoto;
use common\models\Category;
use common\models\FileStorageItem;
use common\models\PlaceType;
use Yii;

use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;

use common\models\Business;
use console\tmp\Property;
use console\tmp\Place;
use console\tmp\Stomatology;
use yii\helpers\FileHelper;

/**
 * Перенос данных из таблиц бизнеса в таблицу business
 */
class BusinessController extends Controller
{
    public function actionMoveData()
    {
        // квартиры
        $propertyStart = microtime(true);
        $properties = Property::find()->all();
        $this->moveData($properties, Business::CATEGORY_PROPERTY);
        Console::output('Время переноса полей для квартир: ' . round(microtime(true) - $propertyStart, 2) . ' сек');
        
        // рестораны
        $placeStart = microtime(true);
        $places = Place::find()->all();
        $this->moveData($places, Business::CATEGORY_PLACE);
        Console::output('Время переноса полей для ресторанов: ' . round(microtime(true) - $placeStart, 2) . ' сек');
        
        // стоматологии
        $stomatologyStart = microtime(true);
        $stomatologies = Stomatology::find()->all();
        $this->moveData($stomatologies, Business::CATEGORY_STOMATOLOGY);
        Console::output('Время переноса полей для стоматологий: ' . round(microtime(true) - $stomatologyStart, 2) . ' сек');
    }
    
    public function moveData($models, $categoryId)
    {
        foreach ($models as $model) {
            $business = Business::findOne([
                'business_object_id' => $model->id,
                'category_id' => $categoryId,
            ]);
            
            if (null === $business) {
                throw new \ErrorException(
                    sprintf("Бизнес с business_object_id = %d в category_id = %d не найден.", $model->id, $categoryId)
                );
            }
            
            $business->updateAttributes([
                'client_id' => $model->client_id,
                'city_id'   => $model->city_id,
                'status'    => $model->status,
            ]);
        }
    }

    public function actionAddDataBusiness() // business/add-data-business
    {
        $start = microtime(true);

        $categories = Category::getСompletedActiveCategories();

        foreach ($categories as $category) {
            $tableName = str_replace('-','_',$category['name_eng']);
            $categoryId = $category['id'];
            Yii::$app->db
                ->createCommand(new Expression("
                UPDATE business
                LEFT JOIN `{$tableName}` ON `{$tableName}`.`business_id` = `business`.`id`
                SET business.created_at = {$tableName}.created_at,
                business.updated_at = {$tableName}.updated_at,
                business.created_by = {$tableName}.created_by,
                business.updated_by = {$tableName}.updated_by
                WHERE category_id = {$categoryId}
            "))->execute();
        }

        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionShowStatusTrue() // business/show-status-true
    {
        $start = microtime(true);

        Yii::$app->db->createCommand('
            UPDATE business b
            LEFT JOIN city c ON c.id = b.city_id
            SET b.show_statistics = 1
            WHERE c.slug = \'mozyr\' || b.client_id = 60')
            ->execute();

        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');

    }

    /**
     * php yii business/photo-resave
     */
    public function actionPhotoResave()
    {
        $start = microtime(true);

        $businessPhotosId = BusinessPhoto::find()
            ->select('id')
            ->where(['like', 'path', '/1/%', false])
            ->column();

        Yii::$app->db->createCommand('
            UPDATE business_photo
            SET path = SUBSTRING(path, 2)
            WHERE path LIKE \'/1/%\'')
            ->execute();

        Yii::$app->db->createCommand('
            UPDATE file_storage_item
            SET path = SUBSTRING(path, 2)
            WHERE path LIKE \'/1/%\'')
            ->execute();

        $businessPhotosQuery = BusinessPhoto::find()
            ->where(['in', 'business_photo.id', $businessPhotosId])
            ->joinWith('business')
            ->with('business.category')
            ->groupBy('business.id');

        foreach ($businessPhotosQuery->batch() as $businessPhotos) {
            foreach ($businessPhotos as $businessPhoto) {
                $this->savePhotos(
                    $businessPhoto->business->business_object_id,
                    $businessPhoto->business->category->name_eng,
                    $businessPhoto->business->category_id,
                    $businessPhoto->business->id
                );
            }
        }

        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function savePhotos($adID, $categoryPath, $business_category_id, $businessId)
    {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $adID;
        $photos = BusinessPhoto::find()->where(['business_id' => $businessId])->all();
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
                    $photoPath = explode('/', $photo['attributes']['path']);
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

    /*public function actionChangePlaceCategory()
    {
        $start = microtime(true);

        $businesses = Business::find()->joinWith('place')->where(['category_id' => Business::CATEGORY_PLACE])->all();

        // @var $businesses Business[]
        foreach ($businesses as $business) {
            $business->place->place_type_id == PlaceType::CAFE ?
                $business->updateAttributes(['category_id' => Business::CATEGORY_CAFE]):
                $business->updateAttributes(['category_id' => Business::CATEGORY_RESTORANY]);
        }


        Console::output('Время : ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
}
