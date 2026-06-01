<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "discout_statistic".
 *
 * @property integer $id
 * @property string $phone_number
 * @property integer $discount_rate
 * @property integer $sms_send_date
 * @property integer $expiration_date
 */
class DiscoutStatistic extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%discout_statistic}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['phone_number', 'discount_rate', 'sms_send_date', 'expiration_date'], 'required'],
            [['discount_rate', 'sms_send_date', 'expiration_date'], 'integer'],
            [['phone_number'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('backend', 'ID'),
            'phone_number' => Yii::t('backend', 'Phone Number'),
            'discount_rate' => Yii::t('backend', 'Discount Rate'),
            'sms_send_date' => Yii::t('backend', 'Sms Send Date'),
            'expiration_date' => Yii::t('backend', 'Expiration Date'),
        ];
    }
}
