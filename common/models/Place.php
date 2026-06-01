<?php

namespace common\models;

use trntv\filekit\behaviors\UploadBehavior;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use himiklab\sitemap\behaviors\SitemapBehavior;
use yii\helpers\Url;
use common\components\sms\Phone;

/**
 * This is the model class for table "place".
 *
 * @property integer $id
 * @property string $slug
 * @property string $name
 * @property string $address
 * @property integer $city_id
 * @property integer $status
 * @property integer $position
 * @property string $description
 * @property double $lat
 * @property double $lng
 * @property integer $place_type_id
 * @property integer $client_id
 * @property integer $clickPosition
 * @property string $checkOpeningHours
 * @property string $email
 * @property double $average_check
 * @property integer $opening_date
 * @property integer $business_id
 * @property boolean $childrens_play_area
 * @property boolean $our_email
 * @property integer $metro_station_id
 * @property string $our_phone
 * @property boolean $parking
 * @property boolean $delivery
 * @property integer $guest_count
 * @property boolean $out_of_city
 *
 * @property Menu[] $menus
 * @property TableReservation[] $TableReservations
 * @property Client $client
 * @property City $city
 * @property PlaceType $placeType
 * @property OpeningHours $openingHours
 * @property Business $business
 */
class Place extends \yii\db\ActiveRecord
{
    const BUSINESS_CATEGORY = 2;
    const TYPE_CAFE = 1;
    const TYPE_RESTORANY = 2;

    public $metricView;
    public $metricClick;

    /**
     * @var int
     */
    public $clickPosition;
    public $phone;

    /**
     * @var array
     */
    public $photos;
    
    /**
     * @var array
     */
    public $menu_files;
    
    /**
     * @var string
     */
    public $checkOpeningHours;
    
    /**
     * Виртуальные поля. Перенесены в таблицу business.
     * 
     * @var int
     * @var int
     * @var int
     */
    public $city_id,
           $client_id,
           $status;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'place';
    }

    /**
     * @inheritdoc
     */
    public function afterSave($insert, $changedAttributes)
    {
        $this->updateCuisineArray();

        $post = Yii::$app->request->post();
        if(isset($post) && !empty($post)){
            $post['Place']['opening_date'] = strtotime(Yii::$app->request->post()['Place']['opening_date']);
        }

        if (!isset($this->business)) {
            $modelBusiness = new Business();
            $modelBusinessPhone = new BusinessPhone();
            $modelVideo = new Video();
            $modelBusiness->client_id = \Yii::$app->user->identity->client->id;

            $post = Yii::$app->request->post();

            $modelBusiness->load($post);
            $modelBusiness->category_id = Business::CATEGORY_PLACE;
            $modelBusiness->business_object_id = $this->id;
            $modelBusiness->save();

            if (!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => Business::CATEGORY_PLACE])->one()) {
                $categoryUser = new CategoryUser();
                $categoryUser->user_id = Yii::$app->user->id;
                $categoryUser->category_id = Business::CATEGORY_PLACE;
                $categoryUser->save();
            }

            if ($this->position) {
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Place::BUSINESS_CATEGORY])->andWhere(['type' => $this->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }

            $this->updateAttributes(['business_id' => $modelBusiness->id]);

            if($modelBusinessPhone->load($post)) {
                if($modelBusinessPhone->viberPhone != '') {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->viberPhone);
                    $newModelBusinessPhone->type = BusinessPhone::VIBER;
                    $newModelBusinessPhone->save();
                }

                if($modelBusinessPhone->whatsAppPhone != '') {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->whatsAppPhone);
                    $newModelBusinessPhone->type = BusinessPhone::WHATSAPP;
                    $newModelBusinessPhone->save();
                }

                foreach($modelBusinessPhone['phone'] as $phone) {
                    if($phone != '') {
                        $modelBusinessPhone = new BusinessPhone();
                        $modelBusinessPhone->business_id = $modelBusiness->id;
                        $modelBusinessPhone->phone = Phone::normalizeNumberBelarus($phone);
                        $modelBusinessPhone->type = BusinessPhone::PHONE;
                        $modelBusinessPhone->save();
                    }
                }
            }

            // Сохраняем видео
            if($modelVideo->load($post)) {
                if($modelVideo->link != '') {
                    $modelVideoNew = new Video();
                    $modelVideoNew->business_id = $modelBusiness->id;
                    $modelVideoNew->link = $modelVideo->link;
                    $modelVideoNew->save();
                }
            }

            $openingHoursModel = new OpeningHours(['business_id' => $modelBusiness->id]);
            $openingHoursModel -> save();
        }

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
              'class' => TimestampBehavior::class,
              'createdAtAttribute' => false,
              'updatedAtAttribute' => false,
            ],
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true
            ],
            'sitemap' => [
                'class' => SitemapBehavior::className(),
                'scope' => function ($model) {
                    $model->select(['place.slug', 'business.updated_at', 'business.city_id', 'place.business_id', 'place.place_type_id'])
                        ->andWhere(['business.status' => 1])
                        ->joinWith('business.city')
                        ->joinWith('placeType')
                        ->all();
                },
                'dataClosure' => function ($model) {
                    $defaultPlaceTypeId = PlaceType::RESTAURANT; //Если заведению не назначен тип, то ссылку делаем как на тип ресторан
                    if (isset($model->business->city->slug)) {
                        return [
                            'loc' => Url::to(
                                [
                                    '/place/listing',
                                    'citySlug' => $model->business->city->slug,
                                    'placeSlug' => $model->slug,
                                    'placeTypeId' => $model->place_type_id ? $model->place_type_id : $defaultPlaceTypeId,
                                ], true),
                            'lastmod' => strtotime($model->business->updated_at),
                            'changefreq' => SitemapBehavior::CHANGEFREQ_DAILY,
                            //'priority' => 0.8
                        ];
                    } else {
                        return '';
                    }
                }
            ],
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'menu_files',
                'multiple' => true,
                'uploadRelation' => 'placeMenuFiles',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
        ];
    }

    public function afterFind()
    {
        if(isset(Yii::$app->controller->behaviorOffStatus) && Yii::$app->controller->behaviorOffStatus){
            $this->detachBehaviors();
        }
        parent::afterFind();
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'address', 'place_type_id', /*'slug', 'email'*/], 'required'],
            ['our_phone', 'required',
                'when' => function ($model) {
                    return $model->fix_phone == true;
                }, 'whenClient' => "function (attribute, value) {
                        return $('#our_phone').val() == true;
            }"],
            [['position', 'place_type_id', 'metro_station_id', 'guest_count'], 'integer'],
            [['email', 'email_recipient'], 'email'],
            [['description', 'phone'], 'string'],
            [['our_phone'], 'string', 'max' => 18],
            [['childrens_play_area', 'our_email', 'parking', 'delivery','out_of_city'], 'boolean'],
            [['lat', 'lng'], 'number'],
            [['slug', 'name', 'address'], 'string', 'max' => 255],
            [['slug'], 'unique'],
            [['average_check'], 'double'],
            [['place_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceType::className(), 'targetAttribute' => ['place_type_id' => 'id']],
            [['photos', 'cuisineArray', 'opening_date', 'menu_files'], 'safe'],
            [['fix_phone', 'promo_status', 'rent_hall', 'fix_on_first_position'], 'boolean'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID Place'),
            'slug' => Yii::t('common', 'Slug'),
            'name' => Yii::t('common', 'Place Name'),
            'address' => Yii::t('common', 'Address'),
            'position' => Yii::t('common', 'Position'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'description' => Yii::t('common', 'Description'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
            'place_type_id' => Yii::t('common', 'Place Type'),
            'fix_phone' => Yii::t('common', 'Fix Phone'),
            'email' => Yii::t('common', 'Email For Orders'),
            'cuisineArray' => Yii::t('common', 'Cuisine'),
            'average_check' => Yii::t('common', 'Average Check'),
            'opening_date' => Yii::t('common', 'Opening Date'),
            'childrens_play_area' => Yii::t('common', 'Childrens Play Area'),
            'our_email' => Yii::t('common', 'Our Email'),
            'email_recipient' => Yii::t('common', 'Email Recipient'),
            'business_id' => Yii::t('common', 'ID Business'),
            'parking' => Yii::t('common', 'Parking'),
            'delivery' => Yii::t('common', 'Delivery'),
            'guest_count' => 'Количество посадочных мест',
            'promo_status' => Yii::t('common', 'Promo Status'),
            'menu_files' => Yii::t('common', 'Menu Files'),
            'metro_station_id' => Yii::t('common', 'Metro Station'),
            'our_phone' => Yii::t('common', 'Our Phone'),
            'out_of_city' => Yii::t('common', 'Out of city'),
            'fix_on_first_position' => 'Зафиксировать на первой позиции',

            // old
            'city_id' => Yii::t('common', 'City'),
            'client_id' => Yii::t('common', 'Client ID'),
            'status' => Yii::t('common', 'Status'),
        ];
    }
    
    public function getPlaceMenuFiles()
    {
        return $this->hasMany(PlaceMenuFiles::className(), ['place_id' => 'id'])->orderBy(['order' => SORT_ASC, 'id' => SORT_ASC]);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricViews()
    {
        return $this->hasMany(MetricView::className(), ['business_id' => 'business_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricClicks()
    {
        return $this->hasMany(MetricPhoneClick::className(), ['business_id' => 'business_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetroStations()
    {
        return $this->hasOne(MetroStation::className(), ['id' => 'metro_station_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMenus()
    {
        return $this->hasMany(Menu::className(), ['place_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTableReservations()
    {
        return $this->hasMany(TableReservation::className(), ['place_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlaceType()
    {
        return $this->hasOne(PlaceType::className(), ['id' => 'place_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpeningHours()
    {
        return $this->hasOne(OpeningHours::className(), ['place_id' => 'id']);
    }
    
    public function getPlaceCuisine()
    {
        return $this->hasMany(PlaceCuisine::className(), ['place_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCuisine()
    {
        return $this->hasMany(Cuisine::className(), ['id' => 'cuisine_id'])
            ->viaTable('place_cuisine', ['place_id' => 'id']);
    }

    private $_cuisineArray;

    public function getCuisineArray()
    {
        if ($this->_cuisineArray === null) {
            $this->_cuisineArray = $this->getCuisine()->select(['id'])->column();
        }

        return $this->_cuisineArray;
    }

    public function setCuisineArray($data)
    {
        $this->_cuisineArray = (array) $data;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }

    private function updateCuisineArray()
    {
        $currentCuisineIds = $this->getCuisine()->select('id')->column();
        $newCuisineIds = $this->getCuisineArray();

        foreach (array_filter(array_diff($newCuisineIds, $currentCuisineIds)) as $cuisineId) {
            if ($cuisine = Cuisine::findOne($cuisineId)) {
                $this->link('cuisine', $cuisine);
            }
        }

        foreach (array_filter(array_diff($currentCuisineIds, $newCuisineIds)) as $cuisineId) {
            if ($cuisineId = Cuisine::findOne($cuisineId)) {
                $this->unlink('cuisine', $cuisineId, true);
            }
        }
    }

    /**
     * Размер шрифта в зависимости от кол-ва символов
     *
     * @return string
     */
    public function emailFontSize()
    {
        $length = strlen($this->email);
        $fontSize = 24;

        if ($length <= 20) {
            $fontSize = 20;
        } elseif ($length <= 24) {
            $fontSize = 18;
        } elseif ($length > 24) {
            $fontSize = 16;
        }

        return 'font-size:' . $fontSize . 'px';
    }

    /**
     * Проверка времени работы заведения и вывод соответствующего сообщения
     * @return string
     */
    public function checkOpeningHours()
    {
        $timeZone = "EUROPE/MINSK";
        // Время начала предупреждения о закрытии
        $warningInterval = new \DateInterval('PT2H'); // 2 часа
        // Префиксы имён столбцов таблицы
        $tableDayNames = [
            'sun',
            'mon',
            'tue',
            'wed',
            'thu',
            'fri',
            'sat'
        ];
        $currentDay = date('w'); // Номер для недели
        $tablePrefix = $tableDayNames[$currentDay]; // Префикс дня недели для столбцов таблицы

        $todayWorkTime = $this->business->openingHours;

        if ($todayWorkTime == null) {
            // не найдено расписание работы
            return "----";
        }

        // Проверка на выходной день
        if ($todayWorkTime[$tablePrefix . '_off']) {
            return "<span class='text-danger'>Выходной день</span>";
        }

        // Находим текущие int значения часов и минут открытия, чтобы установить время DateTime объекта
        $workTimeFromArray = explode(':', $todayWorkTime[$tablePrefix . '_from']);
        $workTimeFromHour = (int)$workTimeFromArray[0];
        $workTimeFromMinutes = isset($workTimeFromArray[1]) ? (int)$workTimeFromArray[1] : 0;

        // Находим текущие int значения часов и минут закрытия, чтобы установить время DateTime объекта
        $workTimeToArray = explode(':', $todayWorkTime[$tablePrefix . '_to']);
        $workTimeToHour = (int)$workTimeToArray[0];
        $workTimeToMinutes = isset($workTimeToArray[1]) ? (int)$workTimeToArray[1] : 0;

        // Объект со временем открытия
        $workTimeFrom = new \DateTime("now", new \DateTimeZone($timeZone));
        $workTimeFrom->setTime($workTimeFromHour, $workTimeFromMinutes);

        // Объект со временем закрытия
        $workTimeTo = new \DateTime("now", new \DateTimeZone($timeZone));
        $workTimeTo->setTime($workTimeToHour, $workTimeToMinutes);

        // Объект со временем активации предупреждения
        $warningTime = clone $workTimeTo;
        $warningTime->sub($warningInterval);

        // Объект с текущим временем
        $currentTime = new \DateTime("now", new \DateTimeZone($timeZone));

        if ($workTimeFrom < $workTimeTo) {
            if ($currentTime >= $workTimeFrom && $currentTime < $warningTime) {
                return "<span class='text-success'>Открыто до {$workTimeTo->format('H:i')}</span>";
            } elseif ($currentTime < $workTimeFrom) {
                // Заготовка для отображения сообщений вида: "Откроется через хх часов хх минут"
                // $openIn = $currentTime->diff($workTimeFrom);
                return "<span class='text-warning'>Откроется в {$workTimeFrom->format('H:i')}</span>";
            } elseif ($currentTime > $workTimeTo) {
                return "<span class='text-danger'>Заведение закрыто</span>";
            } elseif ($currentTime > $warningTime && $currentTime < $workTimeTo) {
                $closeIn = $currentTime->diff($workTimeTo);
                if($closeIn->h != 0) {
                    return "<span class='text-warning'>Закроется через $closeIn->h ч. $closeIn->i м.</span>";
                } else {
                    return "<span class='text-warning'>Закроется через $closeIn->i м.</span>";
                }
            }
        } else {
            // Если время работы указано до 00.00 или относится к разным дням 18.00 - 2.00
            if (($currentTime >= $workTimeFrom || $currentTime < $workTimeTo) && $workTimeTo->format('H:i') == '00:00') {
                return "<span class='text-success'>Открыто до полуночи</span>";
            } elseif ($currentTime >= $workTimeFrom || $currentTime < $workTimeTo) {
                return "<span class='text-success'>Открыто до {$workTimeTo->format('H:i')}</span>";
            } elseif ($currentTime < $workTimeFrom) {
                return "<span class='text-warning'>Откроется в {$workTimeFrom->format('H:i')}</span>";
            }
        }
    }

    public static function totalGuests($provider, $fieldName)
    {
        $total=0;
        foreach($provider as $item){
            $total+=$item[$fieldName];
        }
        return $total;
    }
}

