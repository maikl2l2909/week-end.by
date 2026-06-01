<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "metric_phone_click".
 *
 * @property integer $id
 * @property integer $business_id
 * @property resource $ip
 * @property integer $created_at
 * @property integer $device
 * @property mixed $geo_ip
 * @property boolean $sms_sent
 */
class MetricPhoneClick extends \yii\db\ActiveRecord
{

    const DEVICE_TYPE_MOBILE = 1;
    const DEVICE_TYPE_TABLET = 2;
    const DEVICE_TYPE_DESKTOP = 3;

    public static function getDevise()
    {
        return [
            self::DEVICE_TYPE_MOBILE    => 'Мобильный телефон',
            self::DEVICE_TYPE_TABLET    => 'Планшет',
            self::DEVICE_TYPE_DESKTOP   => 'Компьютер',
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'metric_phone_click';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'updatedAtAttribute' => false
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['business_id', 'created_at', 'sorting_points', 'device'], 'integer'],
            [['sms_sent'], 'boolean'],
            [['ip'], 'string', 'max' => 255],
            [['geo_ip'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'business_id' => Yii::t('common', 'Business ID'),
            'ip' => Yii::t('common', 'Ip'),
            'created_at' => Yii::t('common', 'Created At'),
            'sorting_points' => Yii::t('common', 'Sorting Points'),
            'sms_sent' => 'Сообщние отправлено',
        ];
    }

    public function getBusiness()
    {
        return $this->hasOne(Business::class, ['id' => 'business_id']);
    }
}
