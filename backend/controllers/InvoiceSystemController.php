<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.08.2019
 * Time: 10:49
 */

namespace backend\controllers;

use backend\models\InvoiceSystem;
use backend\services\HutkigroshService;
use common\enums\InvoiceHutkigroshStatus;
use common\models\Hutkigrosh;
use common\models\Invoice;
use yii\web\Controller;

class InvoiceSystemController extends Controller
{
    public function actionBillHutkigrosh(Invoice $invoice, $eripID)
    {
        // подключаем систему оплаты хуткигрош
        $invoiceSystem = new InvoiceSystem(new HutkigroshService($eripID, $invoice));

        // выставляем счёт в Hutkigrosh и возвращает номер созданного счёта
        $billID = $invoiceSystem->billInvoice();

        // ифно о счёте
        $info = $invoiceSystem->getInfoInvoice($billID);

        $hg = new Hutkigrosh();

        /* заполняем и сохраняем модель хг */
        $hg->invoice_id = $invoice->id;
        $hg->erip_id = $eripID;
        $hg->bill_id = $billID;
        $hg->due_date = $info['dueDt'];
        $hg->added_date = $info['addedDt'];
        $hg->payed_date = implode(',', $info['payedDt']);
        $hg->full_name = $info['fullName'];
        $hg->phone = is_array($info['mobilePhone']) ? implode(',', $info['mobilePhone']) : $info['mobilePhone'];
        $hg->phone_notify = $info['notifyByMobilePhone'] === 'true'? true: false;
        $hg->email = $info['email'];
        $hg->email_notify = $info['notifyByEMail'] === 'true'? true: false;
        $hg->address = implode(',', $info['fullAddress']);
        $hg->amount = $info['amt'];
        $hg->currency = $info['curr'];
        $hg->status = InvoiceHutkigroshStatus::getValueByName(\Yii::t('backend',$info['statusEnum']));
        $hg->save();

        $invoice->updateAttributes([
            'billed_at' => (new \DateTime($info['addedDt']))->format('Y-m-d')
        ]);
        return true;
    }

}