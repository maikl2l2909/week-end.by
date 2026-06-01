<?php

namespace common\models;

use trntv\filekit\behaviors\UploadBehavior;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "stomatology".
 *
 * @property integer $id
 * @property string $slug
 * @property string $name
 * @property string $description
 * @property string $address
 * @property integer $client_id
 * @property integer $city_id
 * @property string $city_district_id
 * @property string $neighbourhood_id
 * @property integer $metro_station_id
 * @property string $email
 * @property string $UNP
 * @property string $site
 * @property integer $parking
 * @property double $lat
 * @property double $lng
 * @property integer $installment
 * @property integer $children
 * @property integer $halva
 * @property integer $card_payments
 * @property integer $status
 * @property integer $position
 * @property string $other
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $business_id
 * @property string $our_phone
 *
 * @property MetroStation $metroStation
 * @property City $city
 * @property CityDistrict $cityDistrict
 * @property Client $client
 * @property Neighbourhood $neighbourhood
 */
class Stomatology extends \yii\db\ActiveRecord
{
    const BUSINESS_CATEGORY = 3;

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
        return 'stomatology';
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
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'description', 'address', 'city_district_id', /* 'neighbourhood_id', */ 'UNP'], 'required'],
            ['our_phone', 'required',
                'when' => function ($model) {
                    return $model->fix_phone == true;
                }, 'whenClient' => "function (attribute, value) {
                        return $('#our_phone').val() == true;
            }"],
            [['description', 'other', 'phone'], 'string'],
            [['city_district_id', 'neighbourhood_id', 'metro_station_id', 'parking', 'installment', 'children', 'halva', 'card_payments', 'position', 'business_id'], 'integer'],
            [['lat', 'lng'], 'number'],
            [['slug', 'name', 'address', 'email'], 'string', 'max' => 255],
            [['UNP'], 'string', 'max' => 9],
            [['site'], 'string', 'max' => 50],
            [['metro_station_id'], 'exist', 'skipOnError' => true, 'targetClass' => MetroStation::className(), 'targetAttribute' => ['metro_station_id' => 'id']],
            [['city_district_id'], 'exist', 'skipOnError' => true, 'targetClass' => CityDistrict::className(), 'targetAttribute' => ['city_district_id' => 'id']],
            [['neighbourhood_id'], 'exist', 'skipOnError' => true, 'targetClass' => Neighbourhood::className(), 'targetAttribute' => ['neighbourhood_id' => 'id']],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['photos'], 'safe'],
            [['our_phone'], 'string', 'max' => 18],
            [['fix_phone'], 'boolean'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID Stomatology'),
            'slug' => Yii::t('common', 'Slug'),
            'name' => Yii::t('common', 'Name Stomatology'),
            'description' => Yii::t('common', 'Description'),
            'address' => Yii::t('common', 'Address'),
            'city_district_id' => Yii::t('common', 'City District ID'),
            'neighbourhood_id' => Yii::t('common', 'Neighbourhood ID'),
            'metro_station_id' => Yii::t('common', 'Metro Station ID'),
            'email' => Yii::t('common', 'Email'),
            'UNP' => Yii::t('common', 'Unp'),
            'site' => Yii::t('common', 'Site'),
            'parking' => Yii::t('common', 'parking'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
            'installment' => Yii::t('common', 'Installment'),
            'children' => Yii::t('common', 'Children'),
            'halva' => Yii::t('common', 'Halva'),
            'card_payments' => Yii::t('common', 'Card Payments'),
            'position' => Yii::t('common', 'Position'),
            'other' => Yii::t('common', 'Other'),
            'fix_phone' => Yii::t('common', 'Fix Phone'),
            'business_id' => Yii::t('common', 'ID Business'),
            'our_phone' => Yii::t('common', 'Our Phone'),
            
            // old
            'client_id' => Yii::t('common', 'Client ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'status' => Yii::t('common', 'Status'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMetroStation()
    {
        return $this->hasOne(MetroStation::className(), ['id' => 'metro_station_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCityDistrict()
    {
        return $this->hasOne(CityDistrict::className(), ['id' => 'city_district_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNeighbourhood()
    {
        return $this->hasOne(Neighbourhood::className(), ['id' => 'neighbourhood_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessId()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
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
     * @inheritdoc
     * $reverse - true/false Обратный порядок
     * Выводит названия района и микрорайона в нужном порядке
     * и в зависимости от наличия данных
     */
    public function printLocation($reverse = true)
    {
        if (isset($this->cityDistrict->name)) {
            $districtName = $this->cityDistrict->name;
        } else {
            $districtName = '';
        }

        if (isset($this->neighbourhood->name)) {
            $neighbourhoodName = $this->neighbourhood->name;
        } else {
            $neighbourhoodName = '';
        }

        if ($reverse) {
            if ('' != $neighbourhoodName) {
                echo $neighbourhoodName . ' · ' . $districtName;
            } else {
                echo $districtName;
            }
        } else {
            if ('' != $neighbourhoodName) {
                echo $districtName . ' · ' . $neighbourhoodName;
            } else {
                echo $districtName;
            }
        }
    }
}
