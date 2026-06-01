<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "table_reservation".
 *
 * @property integer $id
 * @property integer $place_id
 * @property string $user_name
 * @property integer $user_phone
 * @property integer $reservation_date
 * @property integer $guests
 * @property string $comment
 * @property resource $ip
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $token
 * @property boolean $type_reservation
 * @property integer $confirm_date
 *
 * @property Place $place
 */
class TableReservation extends \yii\db\ActiveRecord
{
    const SCENARIO_RESERVATION_MANAGER = 'reservation_manager';

    const EXPECTS = 0; // ожидает
    const CONFIRMED = 1; // подтверждён
    const DECLINED = 2; // отклонён
    const OUR_CALL = 3; // наш звонок
    const TO_PAY = 4; // к оплате
    const NON_APPEARANCE = 5; // неявка

    public $place_name;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'table_reservation';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['token', 'default', 'value' => function ($data) {  return md5(date('d-m-y h-i-s').$data['place_id']); }, 'on' => self::SCENARIO_RESERVATION_MANAGER],
            ['type_reservation', 'default', 'value' => 1, 'on' => self::SCENARIO_RESERVATION_MANAGER],
            [['place_id', 'guests', 'token'], 'required'],
            [['place_id', 'guests', 'status', 'created_at', 'updated_at', 'confirm_date'], 'integer'],
            [['comment', 'user_phone'], 'string'],
            [['type_reservation'], 'boolean'],
            [['user_name'], 'string', 'max' => 50],
            [['ip', 'user_phone'], 'string', 'max' => 255],
            [['token'], 'string', 'max' => 40],
            [['place_id'], 'exist', 'skipOnError' => true, 'targetClass' => Place::className(), 'targetAttribute' => ['place_id' => 'id']],
            
            [['reservation_date'], 'required', 'message' => 'На когда забронировать столик?'],
            [['user_name'], 'required', 'message' => 'Как вас зовут?'],
            [['user_phone'], 'required', 'message' => 'На какой номер регистрировать столик?'],
            
            // валидация номера телефона
            [['user_phone'], 'match', 'pattern' => '/^\+375(25|29|33|44)\d{7}$/'],
        ];
    }

    public function scenarios()
    {
        parent::scenarios();

        $scenarios['default'] = [
            'place_id',
            'guests',
            'token',
            'user_name',
            'user_phone',
            'comment',
            'reservation_date',
            'type_reservation',
            'status',
            'created_at',
            'updated_at',
            'confirm_date',
            'ip',
        ];

        $scenarios[self::SCENARIO_RESERVATION_MANAGER] = [
            'place_id',
            'guests',
            'token',
            'user_phone',
            'user_name',
            'comment',
            'reservation_date',
            'type_reservation',
            'status',
            'created_at',
            'updated_at',
            'confirm_date',
            'ip'
        ];

        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'place_id' => Yii::t('common', 'Place ID'),
            'user_name' => Yii::t('common', 'User Name'),
            'user_phone' => Yii::t('common', 'User Phone'),
            'reservation_date' => Yii::t('common', 'Reservation Date'),
            'type_reservation' => Yii::t('common', 'Type reservation'),
            'guests' => Yii::t('common', 'User Guests'),
            'comment' => Yii::t('common', 'Comment'),
            'ip' => Yii::t('common', 'Ip'),
            'status' => Yii::t('common', 'Status'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'confirm_date' => Yii::t('common', 'Confirm Date'),
            'token' => 'Token',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlace()
    {
        return $this->hasOne(Place::className(), ['id' => 'place_id']);
    }

    public static function getStatusList()
    {
        return [
            self::EXPECTS        => 'Ожидает',
            self::CONFIRMED      => 'Подтверждён',
            self::DECLINED       => 'Отклонён',
            self::OUR_CALL       => 'Наш звонок',
            self::TO_PAY         => 'К оплате',
            self::NON_APPEARANCE => 'Неявка',
        ];
    }
}
