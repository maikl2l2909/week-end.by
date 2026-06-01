<?php

namespace common\components\sms;

use common\components\sms\adapter\AdapterInterface;

class Sms
{
    public $adapter;
    
    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
    }
    
    public function send($number, $code)
    {
        return $this->adapter->smsSend($number, $code);
    }
}
