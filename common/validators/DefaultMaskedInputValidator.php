<?php

namespace common\validators;

use yii\validators\RegularExpressionValidator;

class DefaultMaskedInputValidator extends RegularExpressionValidator
{
    const MASK = '+375 (99) 999 99 99';
    
    // +375 (99) 999 99 99
    public $pattern = '~^\+375\s\(\d{2}\)\s\d{3}\s\d{2}\s\d{2}$~';
    
    public $message = 'Введите номер в формате +375 (99) 999 99 99';
}
