<?php
$config = [
    'homeUrl' => Yii::getAlias('@accountUrl'),
    'controllerNamespace' => 'account\controllers',
    'defaultRoute' => 'my-ads/index',
    'components' => [
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'request' => [
            'cookieValidationKey' => env('COOKIE_VALIDATION_KEY'),
//            'baseUrl' => env('ACCOUNT_BASE_URL'),
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\User::class,
            'identityCookie' => [
                'name' => '_account_and_frontend',
                'httpOnly' => true,
                'domain' => '.' . str_replace(['http://', 'https://', '/'], '',ENV('FRONTEND_URL'))
            ],
            'loginUrl' => ['sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => common\behaviors\LoginTimestampBehavior::class,
        ],
        'session' => [
            'name' => 'info-site',
            'cookieParams' => [
                'domain' => '.' . $_SERVER['SERVER_NAME'],
                'httpOnly' => true,
            ],
        ],
        'urlManagerFrontend' => [
            'class' => 'yii\web\urlManager',
            'baseUrl' => env('FRONTEND_URL'),
            'enablePrettyUrl' => true,
            'showScriptName' => false,
        ],
    ],
    'modules' => [],
    'as globalAccess' => [
        'class' => common\behaviors\GlobalAccessBehavior::class,
        'rules' => [
            [
                'controllers' => ['sign-in'],
                'allow' => true,
                'roles' => ['?'],
                'actions' => ['login'],
            ],
            [
                'controllers' => ['sign-in'],
                'allow' => true,
                'roles' => ['@'],
                'actions' => ['logout'],
            ],
            [
                'controllers' => ['site'],
                'allow' => true,
                'roles' => ['?', '@'],
                'actions' => ['error'],
            ],
            [
                'controllers' => ['debug/default'],
                'allow' => true,
                'roles' => ['?'],
            ],
            [
                'controllers' => ['user'],
                'allow' => true,
                'roles' => ['administrator'],
            ],
            [
                'controllers' => ['user'],
                'allow' => false,
            ],
            [
                'allow' => true,
                'roles' => ['manager', 'administrator', 'user'],
            ],
        ],
    ],
];

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
        'generators' => [
            'crud' => [
                'class' => yii\gii\generators\crud\Generator::class,
                'templates' => [
                    'yii2-starter-kit' => Yii::getAlias('@account/views/_gii/templates'),
                ],
                'template' => 'yii2-starter-kit',
                'messageCategory' => 'account',
            ],
        ],
    ];
}

return $config;
