<?php

namespace common\components\sms\adapter;

use ByZer0\SmsAssistantBy\Client;

class SmsAssistentAdapter implements AdapterInterface
{
    public $client;
    
    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function smsSend($phone, $text)
    {
        $this->client->sendMessage($phone, $text);
    }
}
