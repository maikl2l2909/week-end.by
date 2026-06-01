<?php

namespace common\components\sms\adapter;

class RocketSmsAdapter implements AdapterInterface
{
    // Ошибки
    const WRONG_AUTH    = 'WRONG_AUTH';
    const NO_MESSAGE    = 'NO_MESSAGE';
    const NO_PHONE      = 'NO_PHONE';
    
    // Статусы SMS
    const SMS_QUEUED    = 'QUEUED';
    const SMS_SENT      = 'SENT';
    const SMS_DELIVERED = 'DELIVERED';
    const SMS_FAILED    = 'FAILED';
    
    private $login;
    private $password;
    private $sender;
    
    public function __construct($login, $password, $sender = '')
    {
        $this->login = $login;
        $this->password = $password;
        $this->sender = $sender;
    }
    
    public function smsSend($number, $code)
    {
        $data = http_build_query([
            'username' => $this->login,
            'password' => md5($this->password),
            'priority' => true,
            'sender' => $this->sender,
            'phone' => $number,
            'text' => $code,
        ]);

        $ch = curl_init('http://api.rocketsms.by/simple/send');
        
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $data,
        ]);
        
        $result = @json_decode( curl_exec($ch), true );
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new AdapterException(
                'Сервис RocketSMS вернул невалидный JSON-результат. Ошибка: ' . json_last_error_msg()
            );
        }
        
        $errorMessages = [
            self::WRONG_AUTH => 'логин или пароль указан неправильно.',
            self::NO_MESSAGE => 'текст сообщения не передан.',
            self::NO_PHONE   => 'номер телефона не передан.',
        ];
        
        if ( isset($result['error']) ) {
            $errorStatus = $result['error'];
            $errorMessage = isset($errorMessages[$errorStatus]) ? $errorMessages[$errorStatus] : $errorStatus;
            
            throw new AdapterException(
                'Сервис RocketSMS не смог отправить SMS. Ошибка: ' . $errorMessage
            );
        }
        
        if ($result['status'] === self::SMS_FAILED) {
            throw new AdapterException(
                'Ошибка при отправке SMS-сообщения на стороне RocketSMS.'
            );
        }
        
        // [?]
        // return $result;
        return true;
    }
}
