<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 09.08.2019
 * Time: 10:41
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class InvoiceHutkigroshStatus extends BaseEnum
{
    const NOT_SET = 1;
    const PAYMENT_PENDING = 2;
    const OUTSTENDING = 3;
    const DELETED_BY_USER = 4;
    const PAYMENT_CANCELLED = 5;
    const PAYED = 6;

    public static $messageCategory = 'backend';

    public static $list = [
        self::NOT_SET => 'NotSet',
        self::PAYMENT_PENDING => 'PaymentPending',
        self::OUTSTENDING => 'Outstending',
        self::DELETED_BY_USER => 'DeletedByUser',
        self::PAYMENT_CANCELLED => 'PaymentCancelled',
        self::PAYED => 'Payed',
    ];
}