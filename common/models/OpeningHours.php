<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "opening_hours".
 *
 * @property string $mon_from
 * @property string $mon_to
 * @property string $tue_from
 * @property string $tue_to
 * @property string $wed_from
 * @property string $wed_to
 * @property string $thu_from
 * @property string $thu_to
 * @property string $fri_from
 * @property string $fri_to
 * @property string $sat_from
 * @property string $sat_to
 * @property string $sun_from
 * @property string $sun_to
 * @property integer $business_id
 */
class OpeningHours extends \yii\db\ActiveRecord
{
    public $mon_round_the_clock;
    public $tue_round_the_clock;
    public $wed_round_the_clock;
    public $thu_round_the_clock;
    public $fri_round_the_clock;
    public $sat_round_the_clock;
    public $sun_round_the_clock;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'opening_hours';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['business_id'], 'integer'],
            [['mon_from', 'tue_from', 'wed_from', 'thu_from', 'fri_from', 'sat_from', 'sun_from'], 'default', 'value' => '09:00'],
            [['mon_to', 'tue_to', 'wed_to', 'thu_to', 'fri_to', 'sat_to', 'sun_to'], 'default', 'value' => '23:00'],
            [['business_id', 'mon_from', 'mon_to', 'tue_from', 'tue_to', 'wed_from', 'wed_to', 'thu_from', 'thu_to', 'fri_from', 'fri_to', 'sat_from', 'sat_to', 'sun_from', 'sun_to'], 'required'],
            [['mon_from', 'mon_to', 'tue_from', 'tue_to', 'wed_from', 'wed_to', 'thu_from', 'thu_to', 'fri_from', 'fri_to', 'sat_from', 'sat_to', 'sun_from', 'sun_to'], 'string', 'max' => 10],
            [['mon_off', 'tue_off', 'wed_off', 'thu_off', 'fri_off', 'sat_off', 'sun_off'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'mon_from' => Yii::t('common', 'Понедельник С'),
            'mon_to' => Yii::t('common', 'Понедельник До'),
            'tue_from' => Yii::t('common', 'Вторник С'),
            'tue_to' => Yii::t('common', 'Вторник До'),
            'wed_from' => Yii::t('common', 'Среда С'),
            'wed_to' => Yii::t('common', 'Среда До'),
            'thu_from' => Yii::t('common', 'Четверг С'),
            'thu_to' => Yii::t('common', 'Четверг До'),
            'fri_from' => Yii::t('common', 'Пятница С'),
            'fri_to' => Yii::t('common', 'Пятница До'),
            'sat_from' => Yii::t('common', 'Суббота С'),
            'sat_to' => Yii::t('common', 'Суббота До'),
            'sun_from' => Yii::t('common', 'Воскресение С'),
            'sun_to' => Yii::t('common', 'Воскресение До'),
            'business_id' => Yii::t('common', 'business_id'),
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
