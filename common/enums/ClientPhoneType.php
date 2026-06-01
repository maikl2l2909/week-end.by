<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 22.07.2019
 * Time: 16:19
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class ClientPhoneType extends BaseEnum
{
    const MOBILE = 1;
    const HOME = 2;
    const WORK = 3;
    const SKYPE = 4;
    const VIBER = 5;

    public static $messageCategory = 'backend';

    public static $list = [
        self::MOBILE => 'мобильный',
        self::HOME => 'домашний',
        self::WORK => 'рабочий',
        self::SKYPE => 'Skype',
        self::VIBER => 'Viber',
    ];
}