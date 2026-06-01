<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;

use common\components\sms\Phone;
use common\models\Place;
use backend\models\DiscoutStatistic;

class SmsController extends Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\filters\ContentNegotiator::className(),
                'only' => ['send', 'verify', 'discount'],
                'formats' => [
                    'application/json' => \yii\web\Response::FORMAT_JSON,
                ],
            ],
            
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'send'     => ['POST'],
                    'verify'   => ['POST'],
                    'discount' => ['POST'],
                ],
            ],
        ];
    }
    
    // протестировать POST-запросы на https://www.hurl.it/
    // для проверки CSRF-токенов
    /*public function beforeAction($action)
    {            
        $this->enableCsrfValidation = false;
        
        return parent::beforeAction($action);
    }*/
    
    /**
     * 
     */
    public function actionSend()
    {
        // Заполняем куки, чтобы запомнить состояние формы
        $cookies = Yii::$app->response->cookies;
        
        $cookies->add(new \yii\web\Cookie([
            'name' => 'smsform-user_name',
            'value' => Yii::$app->request->post('user_name'),
            'expire' => time() + 60 * 60 * 24 * 30
        ]));
        
        $cookies->add(new \yii\web\Cookie([
            'name' => 'smsform-user_phone',
            'value' => Yii::$app->request->post('user_phone'),
            'expire' => time() + 60 * 60 * 24 * 30
        ]));
                
        $cookies->add(new \yii\web\Cookie([
            'name' => 'smsform-reservation_date',
            'value' => Yii::$app->request->post('reservation_date'),
        ]));
                        
        $cookies->add(new \yii\web\Cookie([
            'name' => 'smsform-guests',
            'value' => Yii::$app->request->post('guests'),
        ]));

        try {
            $userNumber = Yii::$app->request->post('number');
            $randomCode = \common\models\SmsVerify::getRandomCode(3);
            
            if ( !$userNumber = \common\models\SmsVerify::normalizeNumberBelarus($userNumber) ) {
                return [
                    'status'  => 400,
                    'message' => 'Вы не указали номер телефона.',
                ];
            }
            
            $userError = \common\models\SmsVerify::checkNumberMaskBelarus($userNumber);
            
            if (true !== $userError) {
                return [
                    'status'  => 400,
                    'message' => $userError,
                ];
            }

            // Отправляем пользователю SMS со случайным кодом подтверждения
            Yii::$app->sms->sendMessage($userNumber, 'Weekend.by: код ' . $randomCode);

            // Записываем номер телефона и код подтверждения в БД
            $smsVerify = new \common\models\SmsVerify;
            $smsVerify->number = $userNumber;
            $smsVerify->code   = $randomCode;
            $smsVerify->ip     = Yii::$app->request->userIP;
            $smsVerify->save();
            
            return [
                'status'  => 200,
                'message' => 'Код подтверждения отправлен на указанный номер.',
                'data' => [
                    'number' => $userNumber,
                    'code'   => $randomCode,
                ],
            ];
            
        // Когда возникает ошибка на строне сервиса SMS-рассылок
        } catch (\common\components\sms\adapter\AdapterException $e) {
            $errorCode    = $e->getCode();
            $errorMessage = $e->getMessage();
            
            $warningMessage  = "Код ошибки: {$errorCode}. ";
            $warningMessage .= "Текст ошибки: {$errorMessage}.";
            
            // Логируем ошибку от сервиса SMS-рассылок
            Yii::warning($warningMessage, 'SMS');
            
            return [
                'status'  => 500,
                'message' => 'При отправке SMS-кода произошла внутренняя ошибка.',
            ];
        }
    }
    
    /**
     * 
     */
    public function actionVerify()
    {
        $userNumber = Yii::$app->request->post('number');
        $userCode   = Yii::$app->request->post('code');
        
        if (!$userNumber || !$userCode) {
            return [
                'status'  => 400,
                'message' => 'Номер телефона или код подтверждения не передан.',
            ];
        }
        
        $normalizedNumber = \common\models\SmsVerify::normalizeNumberBelarus($userNumber);
        
        $smsVerify = \common\models\SmsVerify::find()->where([
                                                         'number' => $normalizedNumber,
                                                         'status' => \common\models\SmsVerify::STATUS_UNCONFIRMED,
                                                     ])
                                                     ->orderBy('created_at DESC')
                                                     ->one();
        
        // Когда номер телефона не найден в БД
        if (null === $smsVerify) {
            return [
                'status'  => 400,
                'message' => 'Номер телефона не может быть верифицирован.',
            ];
        }
        
        $verifyCode = \yii\helpers\ArrayHelper::getValue($smsVerify, 'code');

        // Когда пользователь ввёл код, который
        // не совпадает с кодом в SMS
        if ($userCode != $verifyCode) {
            return [
                'status'  => 400,
                'message' => 'Введённый код не совпадает с кодом в SMS.',
            ];
        }
        
        // Когда пользователю введёт правильный код в SMS, то изменим статус на STATUS_CONFIRMED
        $smsVerify->status = \common\models\SmsVerify::STATUS_CONFIRMED;
        $smsVerify->update();

        return [
            'status'  => 200,
            'message' => 'SMS-код подтверждён.',
        ];
    }
    
    public function actionDiscount()
    {
        $phone = Phone::normalizeNumberBelarus(Yii::$app->request->post('phone'));
        $place = Place::findOne(Yii::$app->request->post('place_id'));
        
        $errorClientCode = 500;
        $errorClientMessage = 'При отправке SMS произошла внутренняя ошибка.';
        
        if ( ! preg_match('/^\+?375(25|29|33|44)\d{7}$/', $phone) ) {
            return [
                'status' => 400,
                'message' => 'Номер телефона должен быть в формате +375 (xx) xxx-xx-xx',
            ];
        }
        
        if (null === $place) {
            return [
                'status' => $errorClientCode,
                'message' => $errorClientMessage,
            ];
        }
        
        try {
            $expirationDate = (function () {
                $timestamp = time();
                
                $date = new \DateTime;
                $date->setTimestamp($timestamp);
                
                $intervalDate = date_interval_create_from_date_string('6 days');
                date_add($date, $intervalDate);
                
                return $date;
            })();
            
            $formatExpirationDate = date_format($expirationDate, 'd.m.') . ' 23:59';
            Yii::$app->sms->send($phone, "Ваша персональная скидка в {$place->name} 10%. Срок действия: до {$formatExpirationDate}");
            
            $discoutStatistic = new DiscoutStatistic;
            
            $discoutStatistic->load([
                'phone_number' => $phone,
                'discount_rate' => 10,
                'sms_send_date' => time(),
                'expiration_date' => $expirationDate->getTimestamp(),
            ], '');
            
            $discoutStatistic->save();
        } catch (\common\components\sms\adapter\AdapterException $e) {
            $errorCode    = $e->getCode();
            $errorMessage = $e->getMessage();
            
            $warningMessage  = "Код ошибки: {$errorCode}. ";
            $warningMessage .= "Текст ошибки: {$errorMessage}.";
            
            Yii::warning($warningMessage, 'SMS');
            
            return [
                'status'  => $errorClientCode,
                'message' => $errorClientMessage,
            ];
        }
        
        return true;
    }
}
