<?php

namespace common\models;

use Yii;

class ScaleMap extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%scale_maps}}';
    }
    
    public function rules()
    {
        return [
            [['name', 'value'], 'required'],
            [['value'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'name' => Yii::t('common', 'Name'),
            'value' => Yii::t('common', 'Value'),
        ];
    }
    
    public static function getZoom($id)
    {
        $zoom = self::find()
            ->select(['value', 'id'])
            ->where(['id' => $id])
            ->indexBy('id')
            ->column();
        
        return reset($zoom);
    }
}
