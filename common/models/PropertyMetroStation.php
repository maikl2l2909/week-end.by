<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "property_metro_station".
 *
 * @property integer $property_id
 * @property integer $metro_station_id
 *
 * @property MetroStation $metroStation
 * @property Property $property
 */
class PropertyMetroStation extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'property_metro_station';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['property_id', 'metro_station_id'], 'required'],
            [['property_id', 'metro_station_id'], 'integer'],
            [['metro_station_id'], 'exist', 'skipOnError' => true, 'targetClass' => MetroStation::className(), 'targetAttribute' => ['metro_station_id' => 'id']],
            [['property_id'], 'exist', 'skipOnError' => true, 'targetClass' => Property::className(), 'targetAttribute' => ['property_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'property_id' => Yii::t('common', 'Property ID'),
            'metro_station_id' => Yii::t('common', 'Metro Station ID'),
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
    public function getProperty()
    {
        return $this->hasOne(Property::className(), ['id' => 'property_id']);
    }
    
    /**
     * Создаст запись в промежуточной таблице {{%property_metro_station}}
     * 
     * @param int $propertyId
     * @param int $metroStatiodId
     * 
     * @return bool
     */
    public static function create(int $propertyId, int $metroStatiodId)
    {
        $propertyMetroStation = new self;
        
        $propertyMetroStation->property_id = $propertyId;
        $propertyMetroStation->metro_station_id = $metroStatiodId;
        
        return $propertyMetroStation->save();
    }
}
