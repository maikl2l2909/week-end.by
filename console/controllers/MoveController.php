<?php

namespace console\controllers;

use common\models\BusinessPhone;
use common\models\CategoryUser;
use common\models\MenuItem;
use common\models\MenuSection;
use common\models\Menu;
use common\models\MetricPhoneClick;
use common\models\MetricPlaceView;
use common\models\MetricPropertyPhoneClick;
use common\models\MetricPropertyView;
use common\models\MetricView;
use common\models\User;
use Yii;
use yii\console\Controller;
use common\models\Property;
use common\models\PropertyPhoto;
use common\models\Place;
use common\models\PlacePhoto;
use common\models\Stomatology;
use common\models\StomatologyPhoto;
use common\models\Business;
use common\models\BusinessPhoto;
use common\models\OpeningHours;
use common\models\StomatologyOpeningHours;
use common\models\FileStorageItem;
use yii\helpers\FileHelper;

class MoveController extends Controller
{
    /**
     * Начальные действий
     */
    public function actionHelp()
    {   echo '********************HELP********************'.PHP_EOL;
        echo '1-9 move/run - auto move'.PHP_EOL;
        echo '1 - move/property - move property in business'.PHP_EOL;
        echo '2 - move/place - move place in business'.PHP_EOL;
        echo '3 - move/stomatology - move stomatology in business'.PHP_EOL;
        echo '4 - move/in-property - add business_id in property'.PHP_EOL;
        echo '5 - move/in-place - add business_id in place'.PHP_EOL;
        echo '6 - move/in-stomatology - add business_id in stomatology'.PHP_EOL;
        echo '7 - move/property-photo - move property_photo in business_photo'.PHP_EOL;
        echo '8 - move/place-photo - move place_photo in business_photo'.PHP_EOL;
        echo '9 - move/stomatology-photo - stomatology_photo in business_photo'.PHP_EOL;
        echo '10 - move/place-time - add business_id in opening_hours'.PHP_EOL;
        echo '11 - move/stomatology-time - move stomatology-opening_hours in opening_hours'.PHP_EOL;
        echo 'move/menu-item - move photo in new place'.PHP_EOL;
        echo '*****************PHONE*******************'.PHP_EOL;
        echo 'move/property-phone - move phone from property in business_photo'.PHP_EOL;
        echo 'move/place-phone - move phone from place in business_photo'.PHP_EOL;
        echo 'move/stomatology-phone - move phone from stomatology in business_photo'.PHP_EOL;
    }

    /**
     * Перенос Номеров из Квартир
     */
    public function actionPropertyPhone()
    {
        $properties = Property::find()->all();
        foreach ($properties as $property) {
            $business = Business::find()->where(['business_object_id' => $property->id, 'category_id' => Property::BUSINESS_CATEGORY])->one();
            $phone = new BusinessPhone();
            $phone->business_id = $business->id;
            if(isset($property->phone1) && !empty($property->phone1)) {
                $phone->phone = $property->phone1;
                if($phone->save()){
                    echo 'Property:' . $property->id . ': phone1 - ok' . PHP_EOL;
                } else {
                    echo 'Property:' . $property->id . ': phone1 - no' . PHP_EOL;
                }

            }
            if(isset($property->phone2) && !empty($property->phone2)) {
                $phone2 = new BusinessPhone();
                $phone2->business_id = $business->id;
                $phone2->phone = $property->phone2;
                if($phone2->save()){
                    echo 'Property:' . $property->id . ': phone2 - ok' . PHP_EOL;
                } else {
                    echo 'Property:' . $property->id . ': phone2 - no' . PHP_EOL;
                }
            }
        }
    }

    /**
     * Перенос Номеров из Ресторанов
     */
    public function actionPlacePhone()
    {
        $places = Place::find()->all();
        foreach ($places as $place) {
            $business = Business::find()->where(['business_object_id' => $place->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
            $phone = new BusinessPhone();
            $phone->business_id = $business->id;
            if(isset($place->phone1) && !empty($place->phone1)) {
                $phone->phone = $place->phone1;
                if($phone->save()){
                    echo 'Place:' . $place->id . ': phone1 - ok' . PHP_EOL;
                } else {
                    echo 'Place:' . $place->id . ': phone1 - no' . PHP_EOL;
                }
            }
            if(isset($place->phone2) && !empty($place->phone2)) {
                $phone2 = new BusinessPhone();
                $phone2->business_id = $business->id;
                $phone2->phone = $place->phone2;
                if($phone2->save()){
                    echo 'Place:' . $place->id . ': phone2 - ok' . PHP_EOL;
                } else {
                    echo 'Place:' . $place->id . ': phone2 - no' . PHP_EOL;
                }
            }
        }
    }

    /**
     * Перенос Номеров из Ресторанов
     */
    public function actionStomatologyPhone()
    {
        $stomatologies = Stomatology::find()->all();
        foreach ($stomatologies as $stomatology) {
            $business = Business::find()->where(['business_object_id' => $stomatology->id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->one();
            $phone = new BusinessPhone();
            $phone->business_id = $business->id;
            if(isset($stomatology->phone1) && !empty($stomatology->phone1)) {
                $phone->phone = $stomatology->phone1;
                if($phone->save()){
                    echo 'Stomatology' . $stomatology->id . ': phone1 - ok' . PHP_EOL;
                } else {
                    echo 'Stomatology' . $stomatology->id . ': phone1 - no' . PHP_EOL;
                }
            }
            if(isset($stomatology->phone2) && !empty($stomatology->phone2)) {
                $phone2 = new BusinessPhone();
                $phone2->business_id = $business->id;
                $phone2->phone = $stomatology->phone2;
                if($phone2->save()){
                    echo 'Stomatology' . $stomatology->id . ': phone2 - ok' . PHP_EOL;
                } else {
                    echo 'Stomatology' . $stomatology->id . ': phone2 - no' . PHP_EOL;
                }
            }

        }
    }

    /**
     * Начальные действий
     */
    public function actionRun()
    {
        $this->actionProperty();
        $this->actionPlace();
        $this->actionStomatology();
        $this->actionInProperty();
        $this->actionInPlace();
        $this->actionInStomatology();
        $this->actionPropertyPhoto();
        $this->actionPlacePhoto();
        $this->actionStomatologyPhoto();
    }

    /**
     * Перенос фотографий квартир в общую таблицу
     */
    public function actionPropertyPhoto()
    {
        $oldPhotos = PropertyPhoto::find()->all();
        $category = 1;

        $this->savePhoto($oldPhotos, $category);
    }

    /**
     * Перенос фотографий ресторанов в общую таблицу
     */
    public function actionPlacePhoto()
    {
        $oldPhotos = PlacePhoto::find()->all();
        $category = 2;

        $this->savePhoto($oldPhotos, $category);
    }

    /**
     * Перенос фотографий стоматологий в общую таблицу
     */
    public function actionStomatologyPhoto()
    {
        $oldPhotos = StomatologyPhoto::find()->all();
        $category = 3;

        $this->savePhoto($oldPhotos, $category);
    }

    public function savePhoto($oldPhotos, $category) {
        if(isset($oldPhotos) && !empty($oldPhotos)) {
            foreach ($oldPhotos as $oldPhoto) {
                $photo = new BusinessPhoto();

                if($oldPhoto instanceof PropertyPhoto) {
                    $business = Business::find()->where(['business_object_id' => $oldPhoto->property_id, 'category_id' => $category])->one();
                    $photo->business_id = $business->id;
                }
                if($oldPhoto instanceof PlacePhoto) {
                    $business = Business::find()->where(['business_object_id' => $oldPhoto->place_id, 'category_id' => $category])->one();
                    $photo->business_id = $business->id;
                }
                if($oldPhoto instanceof StomatologyPhoto) {
                    $business = Business::find()->where(['business_object_id' => $oldPhoto->stomatology_id, 'category_id' => $category])->one();
                    $photo->business_id = $business->id;
                }

                $photo->path = $oldPhoto->path;
                $photo->base_url = $oldPhoto->base_url;
                $photo->type = $oldPhoto->type;
                $photo->size = $oldPhoto->size;
                $photo->name = $oldPhoto->name;
                $photo->order = $oldPhoto->order;
                $photo->created_at = $oldPhoto->created_at;
                if($category != 2) {
                    $photo->image_width = $oldPhoto->image_width;
                    $photo->image_height = $oldPhoto->image_height;
                }
                $photo->save();
            }
            echo 'True!';
        } else {
            echo 'False';
        }
    }

    /**
     * Перенос id квартиры и id категории в таблицу Business
     */
    public function actionProperty()
    {
        $property = Property::find()->all();
        $category = 1;

        $this->saveBusiness($property, $category);
    }

    /**
     * Перенос id ресторана и id категории в таблицу Business
     */
    public function actionPlace()
    {
        $place = Place::find()->all();
        $category = 2;

        $this->saveBusiness($place, $category);
    }

    /**
     * Перенос id стоматологии и id категории в таблицу Business
     */
    public function actionStomatology()
    {
        $stomatology = Stomatology::find()->all();
        $category = 3;

        $this->saveBusiness($stomatology, $category);
    }

    public function saveBusiness($businessObjects, $category) {
        if(isset($businessObjects) && !empty($businessObjects)) {
            foreach ($businessObjects as $businessObject) {
                $business = new Business();

                $business->category_id = $category;
                $business->business_object_id = $businessObject->id;

                $business->save();
            }
            echo 'True!';
        } else {
            echo 'False!';
        }
    }

    /**
     * Перенос id Business в таблицу Property
     */
    public function actionInProperty()
    {
        $models = Business::find()->where(['category_id' => 1])->all();

        $this->saveInProperty($models);
    }

    public function saveInProperty($models) {
        if(isset($models) && !empty($models)) {
            foreach ($models as $business) {
                $place = Property::find()->where(['id' => $business->business_object_id])->one();
                $place->business_id = $business->id;
                $place->save();
            }
            echo 'True!';
        } else {
            echo 'False!';
        }
    }

    /**
     * Перенос id Business в таблицу Place
     */
    public function actionInPlace()
    {
        $models = Business::find()->where(['category_id' => 2])->all();

        $this->saveInPlace($models);
    }

    public function saveInPlace($models) {
        if(isset($models) && !empty($models)) {
            foreach ($models as $business) {
                $place = Place::find()->where(['id' => $business->business_object_id])->one();
                $place->business_id = $business->id;
                $place->save();
            }
            echo 'True!';
        } else {
            echo 'False!';
        }
    }

    /**
     * Перенос id Business в таблицу Stomatology
     */
    public function actionInStomatology()
    {
        $models = Business::find()->where(['category_id' => 3])->all();

        $this->saveInStomatology($models);
    }

    public function saveInStomatology($models) {
        if(isset($models) && !empty($models)) {
            foreach ($models as $business) {
                $stomatology = Stomatology::find()->where(['id' => $business->business_object_id])->one();
                $stomatology->business_id = $business->id;
                $stomatology->save();
            }
            echo 'True!';
        } else {
            echo 'False!';
        }
    }

    /**
     * Перенос фотографий стоматологий в общую таблицу
     */
    public function actionStomatologyTime()
    {
        $models = StomatologyOpeningHours::find()->all();

        $this->saveStomatologyTime($models);
    }

    public function saveStomatologyTime($models) {
        if(isset($models) && !empty($models)) {
            foreach ($models as $model) {
                $time = new OpeningHours();

                $business = Business::find()->where(['business_object_id' => $model->stomatology_id, 'category_id' => 3])->one();
                $time->business_id = $business->id;
                $time->mon_from = $model->mon_from;
                $time->mon_to = $model->mon_to;
                $time->tue_from = $model->tue_from;
                $time->tue_to = $model->tue_to;
                $time->wed_from = $model->mon_from;
                $time->thu_from = $model->thu_from;
                $time->thu_to = $model->thu_to;
                $time->fri_from = $model->fri_from;
                $time->fri_to = $model->fri_to;
                $time->sat_from = $model->sat_from;
                $time->sat_to = $model->sat_to;
                $time->sun_from = $model->sun_from;
                $time->sun_to = $model->sun_to;

                $time->save();
            }
            echo 'True!';
        } else {
            echo 'False';
        }
    }

    /**
     * Добавление business_id для Ресторанов в opening_hours
     */
    public function actionPlaceTime()
    {
        $models = OpeningHours::find()->all();

        $this->savePlaceTime($models);
    }

    public function savePlaceTime($models) {
        if(isset($models) && !empty($models)) {
            foreach ($models as $model) {
                $business = Business::find()->where(['business_object_id' => $model->place_id, 'category_id' => 2])->one();
                $model->business_id = $business->id;
                $model->save();
            }
            echo 'True!';
        } else {
            echo 'False';
        }
    }

    /**
     * Перенос фото блюд из временной папки 1/фото в menu/place_id/фото
     */
    public function actionMenuItem()
    {
        $menuItems = MenuItem::find()->all();

        foreach ($menuItems as $menuItem) {
            $menuSection = MenuSection::find()->where(['id' => $menuItem->menu_section_id])->one();
            $menu = Menu::find()->where(['id' => $menuSection->menu_id])->one();
            $place = Place::find()->where(['id' => $menu->place_id])->one();
            $this->saveMenuPhoto($place, $menuItem->photo_path);
        }
    }

    //Сохраняет изображения блюд в папку menu с соотетствующим place_id
    public function saveMenuPhoto($place, $placePhoto) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source'). '/menu/' . $place->id;
        //Фото есть в БД
        if(isset($placePhoto) && !empty($placePhoto)) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            $oldPathPhoto = Yii::getAlias('@storage/web/source') . '/' . $placePhoto;
            if (file_exists($oldPathPhoto)) {
                $photoPath = explode(DIRECTORY_SEPARATOR, $placePhoto);
                //Копируем фотографии из временной папки 1 в папку с id ресторана
                if (($photoPath['0'] == '1') || ($photoPath['0'] == $place->id)) {
                    $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);

                    //Изменяем запись в БД об изображениии
                    if($copyStatus) {
                        $oldPath = $placePhoto;
                        $menuItem = MenuItem::find()->where(['photo_path' => $placePhoto])->one();
                        $menuItem->photo['path'] = 'menu/' . $place->id . '/' . $photoPath['1'];
                        $menuItem->save();
                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                        $fileStorageItem->path = 'menu/' . $place->id . '/' . $photoPath['1'];
                        $fileStorageItem->save();
                    }
                }
            }
            echo 'true';
        } else {
            echo 'false';
            //Если в БД нет фото, удаляем пустую папку (id квартиры)
            if (file_exists($newPathDir)) {
                FileHelper::removeDirectory($newPathDir);
            }
        }
    }

    /**
     * Переносит записи о просмотрах и кликах из старых таблиц в новые
     */
    public function actionMetric() {

        // Квартиры, просмотры
        $propViews = MetricPropertyView::find()->where(['>', 'created_at', '1491037200'])->all();
        foreach ($propViews as $propView) {
            $newView = new MetricView;
            $newView->business_id = $propView->property->business_id;
            $newView->ip = $propView->ip;
            $newView->created_at = $propView->created_at;
            $newView->click_position = $propView->click_position;
            $newView->save(false);
        }

        // Заведения, просмотры
        $placeViews = MetricPlaceView::find()->where(['>', 'created_at', '1491037200'])->all();
        foreach ($placeViews as $placeView) {
            $newView = new MetricView;
            $newView->business_id = $placeView->place->business_id;
            $newView->ip = $placeView->ip;
            $newView->created_at = $placeView->created_at;
            $newView->click_position = $placeView->click_position;
            $newView->save(false);
        }

        //
        //
        //

        // Квартиры, показы номера телефона
        $propViews = MetricPropertyPhoneClick::find()->where(['>', 'created_at', '1491037200'])->all();
        foreach ($propViews as $propView) {
            $newView = new MetricPhoneClick();
            $newView->business_id = $propView->property->business_id;
            $newView->ip = $propView->ip;
            $newView->created_at = $propView->created_at;
            $newView->save(false);
        }

    }

    /**
     * Заполняем профили пользователей выбранными типами бизнесов для работы
     */
    public function actionFillCategoryUser()
    {
        $users = User::find()->all();

        foreach ($users as $user) {
            $categoryUser = new CategoryUser();
            $categoryUser->user_id = $user->id;
            $categoryUser->category_id = 1;
            $categoryUser->save();
            $categoryUser = new CategoryUser();
            $categoryUser->user_id = $user->id;
            $categoryUser->category_id = 2;
            $categoryUser->save();
        }
    }

}





















