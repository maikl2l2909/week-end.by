<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "city_photo".
 *
 * @property integer $id
 * @property integer $city_id
 * @property string $path
 * @property string $base_url
 * @property string $type
 * @property integer $size
 * @property string $name
 * @property integer $order
 * @property integer $created_at
 * @property string $image_width
 * @property string $image_height
 *
 * @property City $city
 */
class CityPhoto extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'city_photo';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['city_id', 'path'], 'required'],
            [['city_id', 'size', 'order', 'created_at', 'image_width', 'image_height'], 'integer'],
            [['path'], 'string', 'max' => 1024],
            [['base_url', 'type', 'name'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'city_id' => Yii::t('common', 'City ID'),
            'path' => Yii::t('common', 'Path'),
            'base_url' => Yii::t('common', 'Base Url'),
            'type' => Yii::t('common', 'Type'),
            'size' => Yii::t('common', 'Size'),
            'name' => Yii::t('common', 'Name'),
            'order' => Yii::t('common', 'Order'),
            'created_at' => Yii::t('common', 'Created At'),
            'image_width' => Yii::t('common', 'Image Width'),
            'image_height' => Yii::t('common', 'Image Height'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }
}
