<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.08.2019
 * Time: 14:51
 */

namespace common\components;

use yii\base\Component;

class InvoiceServiceAuthorizationParams extends Component
{
    /* тип сервиса счетов пока просто строкой */
    public function getAuthorizationParams($invoiceServiceType, $eripID)
    {
        $invoiceServicesAuthorizationParams = [
            'hg' => [
                '11133001' => [ // данные для тестов
                    'login' => env('HUTKIROSH_API_TEST_LOGIN'),
                    'pass' => env('HUTKIROSH_API_TEST_PASS'),
                ],
                '12878001' => [
                    'login' => env('HUTKIROSH_API_LOGIN'),
                    'pass' => env('HUTKIROSH_API_PASS'),
                ],
            ]
        ];

        return isset($invoiceServicesAuthorizationParams[$invoiceServiceType][$eripID]) ? $invoiceServicesAuthorizationParams[$invoiceServiceType][$eripID] : null;
    }
}