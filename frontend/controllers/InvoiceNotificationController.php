<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 14.08.2019
 * Time: 14:11
 */

namespace frontend\controllers;

use backend\models\InvoiceSystem;
use backend\services\HutkigroshService;
use common\enums\InvoiceHutkigroshStatus;
use common\models\Hutkigrosh;
use common\models\Invoice;
use yii\web\Controller;

class InvoiceNotificationController extends Controller
{
    public function actionHutkigrosh($purchaseid)
    {
        if (isset($purchaseid)) {
            $hg = Hutkigrosh::find()->where(['bill_id' => $purchaseid])->one();

            /**
             * @var $invoice Invoice
             */
            $invoice = $hg->getInvoice()->one();

            if ($hg) {
                // подключаем систему оплаты хуткигрош
                $invoiceSystem = new InvoiceSystem(new HutkigroshService($hg->erip_id, $invoice));

                // получаем инфо о счёте
                $info = $invoiceSystem->getInfoInvoice($purchaseid);

                // обновляем статус оплаты, и время, если счёт оплатили
                $hg->updateAttributes([
                    'status' => InvoiceHutkigroshStatus::getValueByName(\Yii::t('backend', $info['statusEnum'])),
                    'payed_date' => $info['payedDt'],
                ]);

                $invoice->updateAttributes([
                    'paid_at' => $info['payedDt'],
                ]);
            }
        }
    }
}