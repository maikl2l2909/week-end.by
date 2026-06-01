<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 12.08.2019
 * Time: 10:30
 */

namespace backend\interfaces;


interface iInvoiceSystem
{
    public function bill();
    public function getInfoInvoice($billID);
}