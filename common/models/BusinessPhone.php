<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "business_phone".
 *
 * @property integer $id
 * @property integer $business_id
 * @property string $phone
 * @property string $viberPhone
 * @property string $whatsAppPhone
 * @property integer $type
 *
 * @property Business $business
 */
class BusinessPhone extends \yii\db\ActiveRecord
{
    public $viberPhone;
    public $whatsAppPhone;

    const PHONE = 0;
    const VIBER = 1;
    const WHATSAPP = 2;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'business_phone';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['business_id', 'phone'], 'required'],
            [['business_id', 'type'], 'integer'],
            ['type', 'default', 'value' => 0],
            [['phone', 'viberPhone', 'whatsAppPhone'], 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^[+]\d+$/', 'message' => 'Телефон должно быть в формате +375291111111'],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['viberPhone', 'whatsAppPhone'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common','ID'),
            'business_id' => Yii::t('common','Business ID'),
            'phone' => Yii::t('common','Phone'),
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
