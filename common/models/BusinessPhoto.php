<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "business_photo".
 *
 * @property integer $id
 * @property integer $business_id
 * @property string $path
 * @property string $base_url
 * @property string $type
 * @property integer $size
 * @property string $name
 * @property integer $order
 * @property integer $created_at
 * @property integer $image_width
 * @property integer $image_height
 *
 * @property Business $business
 */
class BusinessPhoto extends \yii\db\ActiveRecord
{
    public $rotate = 0;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'business_photo';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['business_id', 'path'], 'required'],
            [['business_id', 'size', 'order', 'created_at', 'image_width', 'image_height', 'rotate'], 'integer'],
            [['path'], 'string', 'max' => 1024],
            [['base_url', 'type', 'name'], 'string', 'max' => 255],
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
            'business_id' => 'Business ID',
            'path' => 'Path',
            'base_url' => 'Base Url',
            'type' => 'Type',
            'size' => 'Size',
            'name' => 'Name',
            'order' => 'Order',
            'created_at' => 'Created At',
            'image_width' => 'Image Width',
            'image_height' => 'Image Height',
            'rotate' => 'Rotate',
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
