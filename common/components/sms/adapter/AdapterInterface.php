<?php

namespace common\components\sms\adapter;

interface AdapterInterface
{
    public function smsSend($number, $code);
}
