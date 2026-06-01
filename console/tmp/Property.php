<?php

namespace console\tmp;

use Yii;

/**
 * This is the model class for table "property".
 *
 * @property integer $id
 * @property string $slug
 * @property string $address
 * @property string $district
 * @property integer $rooms
 * @property integer $guests
 * @property integer $price
 * @property string $email
 * @property string $phone1
 * @property string $phone2
 * @property string $owner_name
 * @property string $description
 * @property integer $city_id
 * @property integer $city_district_id
 * @property integer $neighbourhood_id
 * @property integer $metro_station_id
 * @property integer $client_id
 * @property double $lat
 * @property double $lng
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $clicked_at
 * @property integer $position
 * @property integer $click_position
 * @property string $title
 * @property integer $hourly_rent
 * @property integer $business_id
 * @property integer $fix_phone
 *
 * @property Business $business
 * @property CityDistrict $cityDistrict
 * @property MetroStation $metroStation
 * @property Neighbourhood $neighbourhood
 * @property City $city
 * @property Client $client
 */
class Property extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'property';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['slug', 'address', 'district', 'rooms', 'guests', 'price', 'phone1', 'owner_name', 'description', 'created_by', 'clicked_at'], 'required'],
            [['rooms', 'guests', 'price', 'city_id', 'city_district_id', 'neighbourhood_id', 'metro_station_id', 'client_id', 'created_by', 'updated_by', 'status', 'created_at', 'updated_at', 'clicked_at', 'position', 'click_position', 'hourly_rent', 'business_id', 'fix_phone'], 'integer'],
            [['description'], 'string'],
            [['lat', 'lng'], 'number'],
            [['slug', 'address', 'email', 'title'], 'string', 'max' => 255],
            [['district', 'owner_name'], 'string', 'max' => 35],
            [['phone1', 'phone2'], 'string', 'max' => 18],
            [['business_id'], 'unique'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['city_district_id'], 'exist', 'skipOnError' => true, 'targetClass' => CityDistrict::className(), 'targetAttribute' => ['city_district_id' => 'id']],
            [['metro_station_id'], 'exist', 'skipOnError' => true, 'targetClass' => MetroStation::className(), 'targetAttribute' => ['metro_station_id' => 'id']],
            [['neighbourhood_id'], 'exist', 'skipOnError' => true, 'targetClass' => Neighbourhood::className(), 'targetAttribute' => ['neighbourhood_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'slug' => 'Slug',
            'address' => 'Address',
            'district' => 'District',
            'rooms' => 'Rooms',
            'guests' => 'Guests',
            'price' => 'Price',
            'email' => 'Email',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'owner_name' => 'Owner Name',
            'description' => 'Description',
            'city_id' => 'City ID',
            'city_district_id' => 'City District ID',
            'neighbourhood_id' => 'Neighbourhood ID',
            'metro_station_id' => 'Metro Station ID',
            'client_id' => 'Client ID',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'clicked_at' => 'Clicked At',
            'position' => 'Position',
            'click_position' => 'Click Position',
            'title' => 'Title',
            'hourly_rent' => 'Hourly Rent',
            'business_id' => 'Business ID',
            'fix_phone' => 'Fix Phone',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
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
    public function getMetroStation()
    {
        return $this->hasOne(MetroStation::className(), ['id' => 'metro_station_id']);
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
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }
}
