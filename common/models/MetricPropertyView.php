<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "metric_property_view".
 *
 * @property integer $id
 * @property integer $property_id
 * @property string $ip
 * @property integer $created_at
 * @property integer $click_position
 *
 * @property Property $property
 */
class MetricPropertyView extends \yii\db\ActiveRecord
{
    public $sum;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'metric_property_view';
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
            [['property_id', 'ip'], 'required'],
            [['created_at'], 'default', 'value' => function () {
                return date(DATE_ISO8601);
            }],
            [['created_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['property_id', 'click_position'], 'integer'],
            [['ip'], 'string', 'max' => 255],
            [['property_id'], 'exist', 'skipOnError' => true, 'targetClass' => Property::className(), 'targetAttribute' => ['property_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'property_id' => Yii::t('common', 'Property ID'),
            'ip' => Yii::t('common', 'Ip'),
            'created_at' => Yii::t('common', 'Created At'),
            'click_position' => Yii::t('common', 'Click Position'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProperty()
    {
        return $this->hasOne(Property::className(), ['id' => 'property_id']);
    }
}

