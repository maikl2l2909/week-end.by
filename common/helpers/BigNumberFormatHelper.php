<?php

namespace common\helpers;

class BigNumberFormatHelper
{
    /**
     * @see https://trello.com/c/5wCxcQ2j
     */
    public static function leadToThousand($value) : string
    {
        return (1000<=$value)
            ? str_replace(',0','',number_format((float)$value/1000,1,',',' ').'k')
            : \Yii::$app->formatter->asDecimal($value);
    }
}