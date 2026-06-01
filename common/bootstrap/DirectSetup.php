<?php

namespace common\bootstrap;

class DirectSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(\common\components\direct\UsersCollection::class, function () use ($app) {
            $users = [];

            foreach ($app->params['yandexDirect'] as $userConfig) {
                $users[] = new \Biplane\YandexDirect\User([
                    'access_token' => $userConfig['access_token'],
                    'login' => $userConfig['login'],
                ]);
            }
            
            return new \common\components\direct\UsersCollection($users);
        });
        
        $container->set(\common\components\direct\ReportsCollection::class, function () use ($app) {
            $reports = [];
            
            $users = \yii\di\Instance::ensure(\common\components\direct\UsersCollection::class);
            
            foreach ($users as $user) {
                $reports[] = new \Biplane\YandexDirect\Api\V5\Reports($user);
            }
            
            return new \common\components\direct\ReportsCollection($reports);
        });
    }
}
