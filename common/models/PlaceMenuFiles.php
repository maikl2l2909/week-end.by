<?php

namespace common\models;

use yii\db\ActiveRecord;

class PlaceMenuFiles extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%place_menu_files}}';
    }
    
    public function rules()
    {
        return [
            [['place_id', 'path'], 'required'],
            [['place_id', 'size', 'order'], 'integer'],
            [['path'], 'string', 'max' => 1024],
            [['base_url', 'type', 'name'], 'string', 'max' => 255],
            [['place_id'], 'exist', 'skipOnError' => true, 'targetClass' => Place::className(), 'targetAttribute' => ['place_id' => 'id']],
        ];
    }
    
    public function getPlace()
    {
        return $this->hasOne(Place::className(), ['id' => 'place_id']);
    }
}