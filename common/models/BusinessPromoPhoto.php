<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "business_promo_photo".
 *
 * @property integer $id
 * @property integer $business_promo_id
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
 * @property BusinessPromo $businessPromo
 */
class BusinessPromoPhoto extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'business_promo_photo';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['business_promo_id', 'path'], 'required'],
            [['business_promo_id', 'size', 'order', 'created_at', 'image_width', 'image_height'], 'integer'],
            [['path'], 'string', 'max' => 1024],
            [['base_url', 'type', 'name'], 'string', 'max' => 255],
            [['business_promo_id'], 'exist', 'skipOnError' => true, 'targetClass' => BusinessPromo::className(), 'targetAttribute' => ['business_promo_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'business_promo_id' => 'Business Promo ID',
            'path' => 'Path',
            'base_url' => 'Base Url',
            'type' => 'Type',
            'size' => 'Size',
            'name' => 'Name',
            'order' => 'Order',
            'created_at' => 'Created At',
            'image_width' => 'Image Width',
            'image_height' => 'Image Height',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusinessPromo()
    {
        return $this->hasOne(BusinessPromo::className(), ['id' => 'business_promo_id']);
    }
}
