<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;

class BusinessAmenities extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%business_amenities}}';
    }
    
    public function rules()
    {
        return [
            [['business_id', 'amenity_id'], 'required'],
            [['business_id', 'amenity_id'], 'integer'],
            [['amenity_id'], 'exist', 'skipOnError' => true, 'targetClass' => Amenities::className(), 'targetAttribute' => ['amenity_id' => 'id']],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
        ];
    }
    
    public function getAmenity()
    {
        return $this->hasOne(Amenities::className(), ['id' => 'amenity_id']);
    }
    
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }
}
