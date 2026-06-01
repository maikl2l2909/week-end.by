<?php

namespace common\models;

use yii\db\ActiveRecord;

class PlaceType extends ActiveRecord
{
    const CAFE = 1;
    const RESTAURANT = 2;
    
    public static function tableName()
    {
        return '{{%place_type}}';
    }
    
    public function getPlaces()
    {
        return $this->hasMany(Place::className(), ['place_type_id' => 'id']);
    }
    
    public static function getList()
    {
        return self::find()
            ->select(['slug', 'id'])
            ->indexBy('id')
            ->column();
    }
}
