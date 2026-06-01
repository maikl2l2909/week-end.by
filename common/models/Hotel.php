<?php

namespace common\models;

use Yii;
use yii\base\InvalidConfigException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "hotel".
 *
 * @property int $id
 * @property int $business_id
 * @property string $name
 * @property string $slug
 * @property string $address
 * @property string $description
 * @property int $city_district_id
 * @property int $neighbourhood_id
 * @property int $metro_station_id
 * @property double $lat
 * @property double $lng
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 * @property int $position
 * @property int $show_on_city_page
 *
 * @property Business $business
 * @property int $categoryID
 */
class Hotel extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    //public $photos;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
            BlameableBehavior::className(),
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['business_id', 'city_district_id', 'neighbourhood_id', 'metro_station_id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'position', 'show_on_city_page'], 'integer'],
            [['name', 'address'], 'required'],
            [['description'], 'string'],
            [['lat', 'lng'], 'number'],
            [['name', 'slug', 'address'], 'string', 'max' => 255],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            //[['photos'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'business_id' => Yii::t('common', 'Business ID'),
            'name' => Yii::t('common', 'Name'),
            'slug' => Yii::t('common', 'Slug'),
            'address' => Yii::t('common', 'Address'),
            'description' => Yii::t('common', 'Description'),
            'city_district_id' => Yii::t('common', 'City District ID'),
            'neighbourhood_id' => Yii::t('common', 'Neighbourhood ID'),
            'metro_station_id' => Yii::t('common', 'Metro Station ID'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'position' => Yii::t('common', 'Position'),
            'show_on_city_page' => Yii::t('common', 'Show On City Page'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        //return $this->hasOne(Business::className(), ['id' => 'business_id']);
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }

    /**
     * @return integer
     */
    public function getCategoryID()
    {
        return Category::findOne(['name_eng' => 'hotel'])->id;
    }

    /**
     * @return bool|string
     */
    public function getBackgroundImageURL()
    {
        try {
            return Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $this->business->businessPhotos[0]['path'],
                'w' => 480,
                'h' => 270,
                'fit' => 'crop',
                'q' => 85,
            ], true);
        } catch (InvalidConfigException $e) {
        }
    }
}
