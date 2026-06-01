<?php
$config = [
    'homeUrl'=>Yii::getAlias('@frontendUrl'),
    'controllerNamespace' => 'frontend\controllers',
    'defaultRoute' => 'site/index',
    'bootstrap' => ['maintenance'],
    'modules' => [
        'account' => [
            'class' => 'frontend\modules\account\Module',
        ],
        'user' => [
            'class' => 'frontend\modules\user\Module',
            //'shouldBeActivated' => true
        ],
        'api' => [
            'class' => 'frontend\modules\api\Module',
            'modules' => [
                'v1' => 'frontend\modules\api\v1\Module'
            ]
        ],
        'sitemap' => [
            'class' => 'himiklab\sitemap\Sitemap',
            'models' => [
                'common\models\City',
                'common\models\Property',
                'common\models\Place'
                // При добавлении заведений нужно будет настроить правильную генерацию URL для Sitemap внутри модели
            ],
            // 'enableGzip' => false, // default is false
            'cacheExpire' => 1*60*60, // 1 h. Default is 24 hours
        ],
    ],
    'components' => [
        'authClientCollection' => [
            'class' => 'yii\authclient\Collection',
            'clients' => [
                'facebook' => [
                    'class' => 'yii\authclient\clients\Facebook',
                    'clientId' => env('FACEBOOK_CLIENT_ID'),
                    'clientSecret' => env('FACEBOOK_CLIENT_SECRET'),
                    'scope' => 'email,public_profile',
                    'attributeNames' => [
                        'name',
                        'email',
                        'first_name',
                        'last_name',
                    ]
                ],
                'vkontakte' => [
                    'class' => 'yii\authclient\clients\VKontakte',
                    'clientId' => env('VK_CLIENT_ID'),
                    'clientSecret' => env('VK_CLIENT_SECRET'),
                    'scope' => 'email',
                    'attributeNames' => [
                        'name',
                        'email',
                        'first_name',
                        'last_name',
                    ]
                ],
                'google' => [
                    'class' => 'yii\authclient\clients\Google',
                    'clientId' => env('GOOGLE_CLIENT_ID'),
                    'clientSecret' => env('GOOGLE_CLIENT_SECRET'),
                ],
                'odnoklassniki' => [
                    'class' => 'kotchuprik\authclient\Odnoklassniki',
                    'applicationKey' => env('OK_APP_PUBLIC_KEY'),
                    'clientId' => env('OK_CLIENT_ID'),
                    'clientSecret' => env('OK_CLIENT_SECRET'),
                ],
                'yandex' => [
                    'class'        => 'yii\authclient\clients\Yandex',
                    'clientId'     => env('YANDEX_CLIENT_ID'),
                    'clientSecret' => env('YANDEX_CLIENT_SECRET')
                ],

            ]
        ],
        'errorHandler' => [
            'errorAction' => 'site/error'
        ],
        'maintenance' => [
            'class' => 'common\components\maintenance\Maintenance',
            'enabled' => function ($app) {
                return $app->keyStorage->get('frontend.maintenance') === 'enabled';
            }
        ],
        'request' => [
//            'baseUrl' => '',
            'cookieValidationKey' => env('COOKIE_VALIDATION_KEY'),
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\User::class,
            'identityCookie' => [
                'name' => '_account_and_frontend',
                'httpOnly' => true,
                'domain' => '.' . $_SERVER['SERVER_NAME']
            ],
            'loginUrl'=>['/user/sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => 'common\behaviors\LoginTimestampBehavior'
        ],
        'session' => [
            'name' => 'info-site',
            'cookieParams' => [
                'domain' => '.' . $_SERVER['SERVER_NAME'],
                'httpOnly' => true,
            ],
        ],
        'opengraph' => [
            'class' => 'fgh151\opengraph\OpenGraph',
        ],
        'urlManagerAccount' => [
            'class' => 'yii\web\urlManager',
            'baseUrl' => env('ACCOUNT_URL'),
            'enablePrettyUrl' => true,
            'showScriptName' => false,
        ],
    ]
];

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'class'=>'yii\gii\Module',
        'generators'=>[
            'crud'=>[
                'class'=>'yii\gii\generators\crud\Generator',
                'messageCategory'=>'frontend'
            ]
        ]
    ];
}

return $config;
