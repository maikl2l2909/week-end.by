<?php

namespace common\validators;

use yii\validators\StringValidator;

class StringPhoneValidator extends StringValidator
{
//    const HELP_TEXT = 'Введите номер телефона в формате +375 (99) 999 99 99 или 80 (99) 999 99 99';
    
    public $min = 7;
    
    public $max = 19;
    
//    public $tooShort = self::HELP_TEXT;
    
//    public $tooLong = self::HELP_TEXT;
}
