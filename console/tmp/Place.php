<?php

namespace console\tmp;

use Yii;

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
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $description
 * @property double $lat
 * @property double $lng
 * @property integer $place_type_id
 * @property integer $client_id
 * @property integer $clicked_at
 * @property string $email
 * @property integer $reservation
 * @property string $phone1
 * @property string $phone2
 * @property integer $business_id
 * @property integer $fix_phone
 * @property double $average_check
 * @property integer $opening_date
 * @property integer $childrens_play_area
 * @property integer $our_email
 * @property string $email_recipient
 *
 * @property Menu[] $menus
 * @property Business $business
 * @property Client $client
 * @property City $city
 * @property PlaceType $placeType
 */
class Place extends \yii\db\ActiveRecord
{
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
    public function rules()
    {
        return [
            [['slug', 'name', 'address', 'city_id'], 'required'],
            [['city_id', 'status', 'position', 'created_at', 'updated_at', 'created_by', 'updated_by', 'place_type_id', 'client_id', 'clicked_at', 'reservation', 'business_id', 'fix_phone', 'opening_date', 'childrens_play_area', 'our_email'], 'integer'],
            [['description'], 'string'],
            [['lat', 'lng', 'average_check'], 'number'],
            [['slug', 'name', 'address'], 'string', 'max' => 255],
            [['email', 'email_recipient'], 'string', 'max' => 50],
            [['phone1', 'phone2'], 'string', 'max' => 20],
            [['slug'], 'unique'],
            [['business_id'], 'unique'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
            [['place_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceType::className(), 'targetAttribute' => ['place_type_id' => 'id']],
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
            'address' => 'Address',
            'city_id' => 'City ID',
            'status' => 'Status',
            'position' => 'Position',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'description' => 'Description',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'place_type_id' => 'Place Type ID',
            'client_id' => 'Client ID',
            'clicked_at' => 'Clicked At',
            'email' => 'Email',
            'reservation' => 'Reservation',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'business_id' => 'Business ID',
            'fix_phone' => 'Fix Phone',
            'average_check' => 'Average Check',
            'opening_date' => 'Opening Date',
            'childrens_play_area' => 'Childrens Play Area',
            'our_email' => 'Our Email',
            'email_recipient' => 'Email Recipient',
        ];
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
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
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
    public function getPlaceType()
    {
        return $this->hasOne(PlaceType::className(), ['id' => 'place_type_id']);
    }
}
