<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "metro_station".
 *
 * @property int $id ID
 * @property int|null $city_id Город
 * @property string $name Станция метро
 * @property float|null $lat
 * @property float|null $lng
 *
 * @property AdSubwayStation[] $adSubwayStations
 * @property Business[] $ads
 * @property City $city
 * @property Place[] $places
 * @property Property[] $properties
 * @property Property[] $properties0
 * @property PropertyMetroStation[] $propertyMetroStations
 */
class MetroStation extends \yii\db\ActiveRecord
{
    public $distance;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'metro_station';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['city_id'], 'integer'],
            [['name'], 'required'],
            [['lat', 'lng', 'distance'], 'number'],
            [['name'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'name' => Yii::t('common', 'Name'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
        ];
    }

    /**
     * Gets query for [[AdSubwayStations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdSubwayStations()
    {
        return $this->hasMany(AdSubwayStation::className(), ['subway_station_id' => 'id']);
    }

    /**
     * Gets query for [[Ads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAds()
    {
        return $this->hasMany(Business::className(), ['id' => 'ad_id'])
            ->viaTable('ad_subway_station', ['subway_station_id' => 'id']);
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
     * @return \yii\db\ActiveQuery
     */
    public function getPlace()
    {
        return $this->hasMany(MetroStation::className(), ['metro_station_id' => 'id']);
    }

    public function getCityName()
    {
        $city = $this->city;
        return $city ? $city->name : '';
    }
    
    /**
     * Получит список всех станций метро по городу или пустой массив
     * 
     * @param int $city_id
     * 
     * @return array
     */
    public static function getAllByCityId($city_id)
    {
        return self::find()
            ->select(['name', 'id'])
            ->where(['city_id' => $city_id])
            ->andWhere(['not', ['city_id' => null]])
            ->indexBy('id')
            ->orderBy('name')
            ->column()
        ;
    }
}
