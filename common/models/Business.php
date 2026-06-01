<?php

namespace common\models;

use common\components\sms\adapter\NullAdapter;
use trntv\filekit\behaviors\UploadBehavior;
use voskobovich\linker\LinkerBehavior;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use himiklab\sitemap\behaviors\SitemapBehavior;
use yii\helpers\Url;

/**
 * This is the model class for table "business".
 *
 * @property int $id
 * @property int $category_id
 * @property int|null $business_object_id
 * @property int|null $client_id
 * @property int|null $city_id
 * @property int|null $status
 *
 * @property AdSubwayStation[] $adSubwayStations
 * @property BusinessPhone[] $businessPhones
 * @property BusinessPhoto[] $businessPhotos
 * @property BusinessPosition[] $businessPositions
 * @property Category $category
 * @property City $city
 * @property Client $client
 * @property Homestead[] $homesteads
 * @property Hotel[] $hotels
 * @property LongTermRental[] $longTermRentals
 * @property LongTermRental $longTermRental
 * @property OpeningHours $openingHours
 * @property Period[] $periods
 * @property Place $place
 * @property Property $property
 * @property Stomatology $stomatology
 * @property MetroStation[] $subwayStations
 * @property Video[] $videos
 * @property boolean $show_statistics
 * @property boolean $send_sms
 * @property integer $start_call_time
 * @property integer $end_call_time
 */
class Business extends \yii\db\ActiveRecord
{
    const CATEGORY_PROPERTY = 1;
    const CATEGORY_PLACE = 2;
    const CATEGORY_STOMATOLOGY = 3;
    const CATEGORY_HOMESTEAD = 4;
    const CATEGORY_CAFE = 5;
    const CATEGORY_RESTORANY = 6;
    const CATEGORY_LONG_TERM_RENTAL = 7;
    const CATEGORY_HOTEL = 8;

    const STATUS_PUBLISHED = 1;
    const STATUS_DRAFT     = 0;

    /**
     * @var array
     */
    public $photos;
    
    /**
     * @var array
     */
    public $phone;

    /**
     * @var string
     */
    public $viberPhone;

    /**
     * @var string
     */
    public $whatsAppPhone;
    
    /**
     * @var array Массив с временным хранением удобств
     */
    public $_amenityArray;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%business}}';
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        if (!$insert && $this->property && isset($changedAttributes['status']) && $this->status == STATUS_ACTIVE) {
            /*
             * если редактирование квартиры, и статус меняется на активный, то проверяем дату последнего клика
             * на "Показать номер телефона" этой квартиры, если даты нет, или она больше 14 дней,
             * то баллы сортировки min - 1 по этой позиции в городе, иначе max + 1
             * */
            if($this->status != $changedAttributes['status']) { // редактирование квартиры
                $lastMetricPhoneClick = MetricPhoneClick::find()->where(['business_id' => $this->id])->all() ?
                    MetricPhoneClick::find()->where(['business_id' => $this->id])->max('created_at') :
                    null;

                $diffDays = $lastMetricPhoneClick ?
                    (new \DateTime())->diff((new \DateTime())->setTimestamp($lastMetricPhoneClick))->days :
                    null;

                if ($lastMetricPhoneClick == null || $diffDays > 14) {
                    $sortingPointsForNewProperty = Property::find()
                            ->joinWith('business')
                            ->where([
                                'business.city_id' => $this->city_id,
                                'property.position' => $this->property->position
                            ])
                            ->andWhere(['not', ['property.id' => $this->property->id]])
                            ->min('sorting_points') - 1;

                    $this->property->updateAttributes([
                        'sorting_points' => $sortingPointsForNewProperty
                    ]);
                } else {
                    $sortingPointsForNewProperty = Property::find()
                            ->joinWith('business')
                            ->where([
                                'business.city_id' => $this->city_id,
                                'property.position' => $this->property->position
                            ])
                            ->andWhere(['not', ['property.id' => $this->property->id]])
                            ->max('sorting_points') + 1;

                    $this->property->updateAttributes([
                        'sorting_points' => $sortingPointsForNewProperty
                    ]);
                }
            }
        }

        $this->updateAmenityArray();

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @return array statuses list
     */
    public static function statuses()
    {
        return [
            self::STATUS_DRAFT => Yii::t('common', 'Draft'),
            self::STATUS_PUBLISHED => Yii::t('common', 'Published'),
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'photos',
                'multiple' => true,
                'uploadRelation' => 'businessPhotos',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
            [
                'class' => LinkerBehavior::class,
                'relations' => [
                    'ad_subway_station_ids' => 'subwayStations',
                ],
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
            [['category_id', 'business_object_id', 'city_id'], 'required'],
            [['category_id', 'business_object_id', 'client_id', 'city_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at', 'favorite_counter'], 'integer'],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
            [['photos', 'phone', 'viberPhone', 'whatsAppPhone', 'amenityArray'], 'safe'],
            [['ad_subway_station_ids'], 'each', 'rule' => ['integer']],
            [['show_statistics', 'send_sms'], 'boolean'],
            [['start_call_time', 'end_call_time'], 'string']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'category_id' => Yii::t('common', 'Category ID'),
            'business_object_id' => Yii::t('common', 'Business Object ID'),
            'client_id' => Yii::t('common', 'Client ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'status' => Yii::t('common', 'Status'),
            'created_at' => 'Создано',
            'updated_at' => 'Обнавлено',
            'created_by' => 'Кем создано',
            'updated_by' => 'Кем обнавлено',
            'show_statistics' => 'Показывать статистику',
            'send_sms' => 'Отправлять смс о просмотре номера телефона',
            'favorite_counter' => 'Кол-во добавлений в избранное',
            'start_call_time' => 'Отправлять смс с',
            'end_call_time' => 'Отправлять смс до'
        ];
    }

    /**
     * Gets query for [[AdSubwayStations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdSubwayStations()
    {
        return $this->hasMany(AdSubwayStation::className(), ['ad_id' => 'id']);
    }

    /**
     * Gets query for [[BusinessPhones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessPhones()
    {
        return $this->hasMany(BusinessPhone::className(), ['business_id' => 'id']);
    }

    /**
     * Gets query for [[BusinessPhotos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessPhotos()
    {
        return $this->hasMany(BusinessPhoto::className(), ['business_id' => 'id'])
            ->orderBy(['-[[order]]' => SORT_DESC, 'id' => SORT_ASC]);
    }

    /**
     * Gets query for [[BusinessPositions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessPositions()
    {
        return $this->hasMany(BusinessPosition::className(), ['business_id' => 'id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[City]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }
    
    public function getComplaints()
    {
        return $this->hasMany(Complaint::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpeningHours()
    {
        return $this->hasOne(OpeningHours::className(), ['business_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProperty()
    {
        return $this->hasOne(Property::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlace()
    {
        return $this->hasOne(Place::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStomatology()
    {
        return $this->hasOne(Stomatology::className(), ['business_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHomestead()
    {
        return $this->hasOne(Homestead::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotel()
    {
        return $this->hasOne(Hotel::class, ['business_id' => 'id']);
    }

    /**
     * Gets query for [[LongTermRental]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLongTermRental()
    {
        return $this->hasOne(LongTermRental::class, ['business_id' => 'id']);
    }

    /**
     * Gets query for [[SubwayStations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubwayStations()
    {
        return $this->hasMany(MetroStation::class, ['id' => 'subway_station_id'])
            ->viaTable('ad_subway_station', ['ad_id' => 'id']);
    }

    /**
     * Gets query for [[Videos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasMany(Video::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricViews()
    {
        return $this->hasMany(MetricView::className(), ['business_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetricClicks()
    {
        return $this->hasMany(MetricPhoneClick::className(), ['business_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAmenity()
    {
        return $this->hasMany(Amenity::className(), ['id' => 'amenity_id'])
                    ->viaTable('business_amenities', ['business_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessAmenities()
    {
        return $this->hasMany(BusinessAmenities::className(), ['business_id' => 'id']);
    }
    
    /**
     * Получает значение виртуального свойства amenityArray
     * 
     * @return array
     */
    public function getAmenityArray()
    {
        if ($this->_amenityArray === null) {
            $this->_amenityArray = $this->getAmenity()->select('id')->column();
        }

        return $this->_amenityArray;
    }
    
    /**
     * Устанавливает значение виртуального свойства amenityArray
     * 
     * @param array
     * 
     * @return void
     */
    public function setAmenityArray($data)
    {
        $this->_amenityArray = (array) $data;
    }
    
    /**
     * Сравнивает и добавляет/удаляет значения удобств при записи в БД
     * 
     * @return void
     */
    private function updateAmenityArray()
    {
        $currentIds = $this->getAmenity()->select('id')->column();
        $newIds = $this->getAmenityArray();

        foreach (array_filter(array_diff($newIds, $currentIds)) as $id) {
            if ($model = Amenity::findOne($id)) {
                $this->link('amenity', $model);
            }
        }

        foreach (array_filter(array_diff($currentIds, $newIds)) as $id) {
            if ($id = Amenity::findOne($id)) {
                $this->unlink('amenity', $id, true);
            }
        }
    }
    
    /**
     * Получает название типа бизнеса из константы класса,
     * которое должно быть одновременно и название связи к типу
     * бизнеса. Например: CATEGORY_PLACE -> getPlace(), где
     * названия "place" должны совпадать.
     * 
     * @param string $prefix
     * 
     * @return string
     */
    public function getTypeName($prefix = 'CATEGORY_')
    {
        $reflection = new \ReflectionClass($this);
        $constants = $reflection->getConstants();
        
        foreach ($constants as $name => $value) {
            if ( ! preg_match("/^{$prefix}/", $name) ) {
                unset($constants[$name]);
            }
        }
        
        $name = array_search($this->category_id, $constants);
        return strtolower( str_replace($prefix, '', $name) );
    }
}
