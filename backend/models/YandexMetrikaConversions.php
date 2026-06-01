<?php

namespace backend\models;

class YandexMetrikaConversions extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%yandex_metrika_conversions}}';
    }
    
    public function rules()
    {
        return [
            [['date'], 'required'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['conversion_rate'], 'number'],
            [['city_id'], 'integer'],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }
    
    public function getCity()
    {
        return $this->hasOne(\common\models\City::class, ['id' => 'city_id']);
    }
}
