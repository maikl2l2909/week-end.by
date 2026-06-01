<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "metric_stomatology_view".
 *
 * @property integer $id
 * @property integer $stomatology_id
 * @property string $ip
 * @property integer $created_at
 * @property integer $click_position
 *
 * @property Stomatology $stomatology
 */
class MetricStomatologyView extends \yii\db\ActiveRecord
{
    public $sum;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'metric_stomatology_view';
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
            [['stomatology_id', 'ip'], 'required'],
            [['created_at'], 'default', 'value' => function () {
                return date(DATE_ISO8601);
            }],
            [['created_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['stomatology_id', 'click_position'], 'integer'],
            [['ip'], 'string', 'max' => 255],
            [['stomatology_id'], 'exist', 'skipOnError' => true, 'targetClass' => Stomatology::className(), 'targetAttribute' => ['stomatology_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'stomatology_id' => Yii::t('common', 'Stomatology ID'),
            'ip' => Yii::t('common', 'Ip'),
            'created_at' => Yii::t('common', 'Created At'),
            'click_position' => Yii::t('common', 'Click Position'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStomatology()
    {
        return $this->hasOne(Property::className(), ['id' => 'stomatology_id']);
    }
}

