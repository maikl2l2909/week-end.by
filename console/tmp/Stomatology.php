<?php

namespace console\tmp;

use Yii;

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
 * @property integer $city_district_id
 * @property integer $neighbourhood_id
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
 * @property string $phone1
 * @property string $phone2
 * @property integer $business_id
 * @property integer $fix_phone
 * @property integer $clicked_at
 *
 * @property Business $business
 */
class Stomatology extends \yii\db\ActiveRecord
{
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
    public function rules()
    {
        return [
            [['slug', 'name', 'description', 'address', 'client_id', 'city_id', 'city_district_id', 'neighbourhood_id', 'UNP'], 'required'],
            [['description', 'other'], 'string'],
            [['client_id', 'city_id', 'city_district_id', 'neighbourhood_id', 'metro_station_id', 'parking', 'installment', 'children', 'halva', 'card_payments', 'status', 'position', 'created_at', 'updated_at', 'created_by', 'updated_by', 'business_id', 'fix_phone', 'clicked_at'], 'integer'],
            [['lat', 'lng'], 'number'],
            [['slug', 'name', 'address', 'email'], 'string', 'max' => 255],
            [['UNP'], 'string', 'max' => 9],
            [['site'], 'string', 'max' => 50],
            [['phone1', 'phone2'], 'string', 'max' => 20],
            [['business_id'], 'unique'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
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
            'name' => 'Name',
            'description' => 'Description',
            'address' => 'Address',
            'client_id' => 'Client ID',
            'city_id' => 'City ID',
            'city_district_id' => 'City District ID',
            'neighbourhood_id' => 'Neighbourhood ID',
            'metro_station_id' => 'Metro Station ID',
            'email' => 'Email',
            'UNP' => 'Unp',
            'site' => 'Site',
            'parking' => 'Parking',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'installment' => 'Installment',
            'children' => 'Children',
            'halva' => 'Halva',
            'card_payments' => 'Card Payments',
            'status' => 'Status',
            'position' => 'Position',
            'other' => 'Other',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'business_id' => 'Business ID',
            'fix_phone' => 'Fix Phone',
            'clicked_at' => 'Clicked At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }
}
