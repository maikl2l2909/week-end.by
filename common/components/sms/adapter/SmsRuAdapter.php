<?php

namespace common\components\sms\adapter;

class SmsRuAdapter implements AdapterInterface
{
    public $client;

    public function __construct(\Zelenin\SmsRu\Api $client)
    {
        $this->client = $client;
    }

    public function smsSend($number, $code)
    {
        $sms = $this->client->smsSend(
            new \Zelenin\SmsRu\Entity\Sms($number, $code)
        );
        
        if ($sms->code !== '100') {
            throw new AdapterException(
                $sms->getDescription(),
                $sms->code
            );
        }
        
        return $sms;
    }
}
