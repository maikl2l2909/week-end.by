<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class SmsVerify extends ActiveRecord
{
    const STATUS_UNCONFIRMED = 0;
    const STATUS_CONFIRMED   = 1;
    
    public static function tableName()
    {
        return 'sms_verify';
    }
    
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    public function rules()
    {
        return [
            [['number', 'code', 'ip'], 'required'],
            [['code', 'status', 'created_at', 'updated_at'], 'integer'],
            [['number', 'ip'], 'string', 'max' => 255],
        ];
    }
    
    public static function getRandomCode($count = 3)
    {
        $code = '';
        
        for ($i = 0; $i < $count; $i++) {
            $code .= rand(1, 9);
        }
        
        return $code;
    }
    
    public static function normalizeNumberBelarus($number)
    {
        $data = str_split($number);
        $normalized = '';

        foreach ($data as $symbol) {
            if (is_numeric($symbol)) {
                $normalized .= $symbol;
            }
        }
        
        if ( // 8 (029) 777-77-77 -> +375 (29) 777-77-77
            strlen($normalized) == 11 &&
            substr($normalized, 0, 2) == '80'
        ) {
            return '375' . substr($normalized, -9);
        }
        
        return $normalized;
    }
    
    public static function checkNumberMaskBelarus($number)
    {
        $operatorCodes = ['25', '29', '33', '44'];
        
        if (strlen($number) != 12) {
            return 'Введите номер в формате +375 (xx) xxx-xx-xx';
        }
        
        if (substr($number, 0, 3) !== '375') {
            return 'Номер телефона должен начинаться с +375';
        }

        if ( !in_array(substr($number, 3, 2), $operatorCodes) ) {
            return 'Вы указали неверный код оператора';
        }
        
        return true;
    }
}
