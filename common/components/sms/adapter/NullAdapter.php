<?php

namespace common\components\sms\adapter;

class NullAdapter implements AdapterInterface
{
    public function smsSend($number, $code)
    {
        return;
    }
}
