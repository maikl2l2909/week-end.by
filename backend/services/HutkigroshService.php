<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 09.08.2019
 * Time: 17:19
 */

namespace backend\services;

use backend\interfaces\iInvoiceSystem;
use backend\models\HootkiGrosh;
use common\models\ClientPhoneRole;
use common\models\Invoice;

class HutkigroshService implements iInvoiceSystem
{
    private $hg;
    private $eripID;
    private $invoice;
    private $billID;

    public function __construct($eripID, Invoice $invoice)
    {
        $this->eripID = $eripID;
        $this->invoice = $invoice;

        $invoiceServicesAuthorizationParams = \Yii::$app->invoiceServiceAuthorization->getAuthorizationParams('hg', $eripID);

        if ($invoiceServicesAuthorizationParams) { // если данные для авторизации есть
            $user = $invoiceServicesAuthorizationParams['login'];
            $pwd = $invoiceServicesAuthorizationParams['pass']; // пароль
            $is_test = ($eripID == '11133001' ? true : false); // тестовый api
            $this->hg = new HootkiGrosh($is_test); // унаследованая модель от \Alexantr\HootkiGrosh\HootkiGrosh
            $res = $this->hg->apiLogIn($user, $pwd);

            // Ошибка авторизации
            if (!$res) {
                $this->hg->apiLogOut(); // Завершаем сеанс
                exit;
            }
        } else {
            exit;
        }

    }

    public function bill()
    {
        $phone = $this->invoice->client->getClientPhones()->andWhere(['client_phone_role_id' => ClientPhoneRole::INVOICE_ROLE])->one() ?
            $this->invoice->client->getClientPhones()->andWhere(['client_phone_role_id' => ClientPhoneRole::INVOICE_ROLE])->one()->phone :
            $this->invoice->client->getClientPhones()->one()->phone;

        $data = [
            'eripId' => $this->eripID,
            'invId' => $this->invoice->id,
            'dueDt' => $this->invoice->due_date,
            'fullName' => $this->invoice->client->company_name,
            'mobilePhone' => $phone,
            'notifyByMobilePhone' => true,
            'email' => $this->invoice->client->email,
            'notifyByEMail' => true,
            'amt' => $this->invoice->total,
            'products' => [
                [
                    'invItemId' => 'HG',
                    'desc' => 'За рекламные услуги',
                    'count' => 1,
                    'amt' => $this->invoice->total,
                ],
            ],
        ];

        $this->billID = $this->hg->apiBillNew($data);
        if (!$this->billID) {
            echo $this->hg->getError();
            $this->hg->apiLogOut(); // Завершаем сеанс
            exit;
        }

        $status = $this->hg->apiBillStatus($this->billID);
        if (!$status) {
            echo $this->hg->getError();
            $this->hg->apiLogOut(); // Завершаем сеанс
            exit;
        }

        return $this->billID;
    }

    public function getInfoInvoice($billID)
    {
        return $this->hg->apiBillInfo($billID);
    }
}