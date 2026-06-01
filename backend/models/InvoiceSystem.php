<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.08.2019
 * Time: 10:32
 */

namespace backend\models;

use backend\interfaces\iInvoiceSystem;

class InvoiceSystem
{
    public $invoiceSystem;

    function __construct(iInvoiceSystem $invoiceSystem)
    {
        $this->invoiceSystem = $invoiceSystem;
    }

    public function billInvoice()
    {
         return $this->invoiceSystem->bill();
    }

    public function getInfoInvoice($billID)
    {
        return $this->invoiceSystem->getInfoInvoice($billID);
    }
}