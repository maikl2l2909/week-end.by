<?php
$config = [
    'name'=>'Weekend.by',
    'vendorPath'=>dirname(dirname(__DIR__)).'/vendor',
    'extensions' => require(__DIR__ . '/../../vendor/yiisoft/extensions.php'),
    'sourceLanguage'=>'en-US',
    'language'=>'ru-RU',
    'bootstrap' => [
        'mobileDetect',
        'log',
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [

        'assetManager' => [
            'bundles' => [
                'dosamigos\google\maps\MapAsset' => [
                    'options' => [
                        'key' => env('GOOGLE_MAPS_API_KEY'),
                    ],
                ],
                'yii\web\JqueryAsset' => [
                    'js' => [
                        YII_ENV_DEV ? 'jquery.js' : 'jquery.min.js'
                    ]
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [
                        YII_ENV_DEV ? 'css/bootstrap.css' : 'css/bootstrap.min.css',
                    ]
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => [
                        YII_ENV_DEV ? 'js/bootstrap.js' : 'js/bootstrap.min.js',
                    ]
                ]
            ]
        ],

        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'itemTable' => '{{%rbac_auth_item}}',
            'itemChildTable' => '{{%rbac_auth_item_child}}',
            'assignmentTable' => '{{%rbac_auth_assignment}}',
            'ruleTable' => '{{%rbac_auth_rule}}'
        ],

        'cache' => [
            'class' => 'yii\caching\FileCache',
            'cachePath' => '@common/runtime/cache'
        ],

        'commandBus' => [
            'class' => 'trntv\bus\CommandBus',
            'middlewares' => [
                [
                    'class' => '\trntv\bus\middlewares\BackgroundCommandMiddleware',
                    'backgroundHandlerPath' => '@console/yii',
                    'backgroundHandlerRoute' => 'command-bus/handle',
                ]
            ]
        ],

        'formatter'=> [
            'class' => 'yii\i18n\Formatter',
            'currencyCode' => 'BYN',
            'numberFormatterOptions' => [
                \NumberFormatter::MAX_FRACTION_DIGITS => 0,
            ],
        ],

        'glide' => [
            'class' => 'trntv\glide\components\Glide',
            'sourcePath' => '@storage/web/source',
            'cachePath' => '@storage/cache',
            'urlManager' => 'urlManagerStorage',
            'maxImageSize' => env('GLIDE_MAX_IMAGE_SIZE'),
            'signKey' => env('GLIDE_SIGN_KEY')
        ],

        'mailer' => [
            'class' => \yii\swiftmailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => YII_ENV_PROD ? false : true,
            'messageConfig' => [
                'charset' => 'utf-8',
                'from' => [
                    env('YANDEX_CONNECT_ADMIN_EMAIL') => env('YANDEX_CONNECT_ADMIN_NAME'),
                ],
            ],
            'transport' => [
                'class' => \Swift_SmtpTransport::class,
                'host' => 'smtp.yandex.ru',
                'username' => env('YANDEX_CONNECT_ADMIN_EMAIL'),
                'password' => env('YANDEX_CONNECT_ADMIN_PASSWORD'),
                'port' => '465',
                'encryption' => 'ssl',
            ],
        ],

        'db'=>[
            'class'=>'yii\db\Connection',
            'dsn' => env('DB_DSN'),
            'username' => env('DB_USERNAME'),
            'password' => env('DB_PASSWORD'),
            'tablePrefix' => env('DB_TABLE_PREFIX'),
            'charset' => 'utf8',
            'enableSchemaCache' => YII_ENV_PROD,
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                'db'=>[
                    'class' => 'yii\log\DbTarget',
                    'levels' => ['error', 'warning'],
                    'except'=>['yii\web\HttpException:*', 'yii\i18n\I18N\*'],
                    'prefix'=>function () {
                        $url = !Yii::$app->request->isConsoleRequest ? Yii::$app->request->getUrl() : null;
                        return sprintf('[%s][%s]', Yii::$app->id, $url);
                    },
                    'logVars'=>[],
                    'logTable'=>'{{%system_log}}'
                ]
            ],
        ],

        'i18n' => [
            'translations' => [
                'app'=>[
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath'=>'@common/messages',
                ],
                '*'=> [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath'=>'@common/messages',
                    'fileMap'=>[
                        'common'=>'common.php',
                        'backend'=>'backend.php',
                        'account'=>'account.php',
                        'frontend'=>'frontend.php',
                    ],
                    'on missingTranslation' => ['\backend\modules\i18n\Module', 'missingTranslation']
                ],
                /* Uncomment this code to use DbMessageSource
                 '*'=> [
                    'class' => 'yii\i18n\DbMessageSource',
                    'sourceMessageTable'=>'{{%i18n_source_message}}',
                    'messageTable'=>'{{%i18n_message}}',
                    'enableCaching' => YII_ENV_DEV,
                    'cachingDuration' => 3600,
                    'on missingTranslation' => ['\backend\modules\i18n\Module', 'missingTranslation']
                ],
                */
            ],
        ],

        'fileStorage' => [
            'class' => '\trntv\filekit\Storage',
            'baseUrl' => '@storageUrl/source',
            'filesystem' => [
                'class' => 'common\components\filesystem\LocalFlysystemBuilder',
                'path' => '@storage/web/source'
            ],
            'as log' => [
                'class' => 'common\behaviors\FileStorageLogBehavior',
                'component' => 'fileStorage'
            ]
        ],

        'keyStorage' => [
            'class' => 'common\components\keyStorage\KeyStorage'
        ],

        'urlManagerBackend' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => Yii::getAlias('@backendUrl')
            ],
            require(Yii::getAlias('@backend/config/_urlManager.php'))
        ),
        'urlManagerAccount' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => Yii::getAlias('@accountUrl')
            ],
            require(Yii::getAlias('@account/config/_urlManager.php'))
        ),
        'urlManagerFrontend' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => Yii::getAlias('@frontendUrl')
            ],
            require(Yii::getAlias('@frontend/config/_urlManager.php'))
        ),
        'urlManagerStorage' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo'=>Yii::getAlias('@storageUrl')
            ],
            require(Yii::getAlias('@storage/config/_urlManager.php'))
        ),

        'seotools' => [
            'class' => 'ryhor123\seotools\Component',
        ],
                            
        // SMS
        'sms' => function () {
            // Для отправки сообщений должен быть указан в лич кабинете разрешённый IP-адресс отправителя
            $guzzleClient = new \ByZer0\SmsAssistantBy\Http\GuzzleClient;
            $client = new \ByZer0\SmsAssistantBy\Client($guzzleClient);

            $client
                ->setUsername(env('SMS_ASSISTENT_USERNAME'))
                ->setPassword(env('SMS_ASSISTENT_PASSWORD'))
                ->setSender(env('SMS_ASSISTENT_SENDER') ? env('SMS_ASSISTENT_SENDER') : 'TEST-assist')
            ;

            return $client;
        },
        'mobileDetect' => [
            'class' => Mobile_Detect::class,
        ],
        'yandexMapsApi' => [
            'class' => 'mirocow\yandexmaps\Api',
            'apikey' => env('YANDEX_MAP_API_KEY'),
            'packages' => [
                'Map',
                'package.search'
            ],
        ],
        'reCaptcha' => [
            'name' => 'reCaptcha',
            'class' => \himiklab\yii2\recaptcha\ReCaptcha::class,
            'siteKey' => env('RECAPTCHA_SITE_KEY'),
            'secret' => env('RECAPTCHA_SECRET_KEY'),
        ],
        'invoiceServiceAuthorization' => [
            'class' => '\common\components\InvoiceServiceAuthorizationParams'
        ],
        'geolocation' => [
            'class' => 'rodzadra\geolocation\Geolocation',
        ],
    ],
    'params' => [
        'adminEmail' => env('ADMIN_EMAIL'),
        'robotEmail' => env('ROBOT_EMAIL'),
        'availableLocales'=>[
            'en-US'=>'English (US)',
            'ru-RU'=>'Русский (РФ)',
            // 'uk-UA'=>'Українська (Україна)',
            // 'es' => 'Español',
            // 'zh-CN' => '简体中文',
        ],
        'yandexMetrika' => [
            'token' => env('YANDEX_METRIKA_TOKEN'),
            'counterId' => env('YANDEX_METRIKA_COUNTER_ID'),
            'goalId' => 32462901,
        ],
        'yandexDirect' => [// does not work any more, see \common\bootstrap\DirectSetup
            [
                'access_token' => env('YANDEX_DIRECT_TOKEN'),
                'login' => env('YANDEX_DIRECT_LOGIN'),
            ],
        ],
        'googleAdWords' => [
            'ADWORDS' => [
                'developerToken' => env('GOOGLE_ADWORDS_DEVELOPER_TOKEN'),
                'clientCustomerId' => env('GOOGLE_ADWORDS_CLIENT_CUSTOMER_ID'),
            ],
            'OAUTH2' => [
                'clientId' => env('GOOGLE_ADWORDS_CLIENT_ID'),
                'clientSecret' => env('GOOGLE_ADWORDS_CLIENT_SECRET'),
                'refreshToken' => env('GOOGLE_ADWORDS_REFRESH_TOKEN'),
            ],
        ],
    ],
];

if (YII_ENV_PROD) {
    $config['components']['log']['targets']['email'] = [
        'class' => 'yii\log\EmailTarget',
        'except' => ['yii\web\HttpException:*'],
        'levels' => ['error', 'warning'],
        'message' => ['from' => env('ROBOT_EMAIL'), 'to' => env('ADMIN_EMAIL')]
    ];
}

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class'=>'yii\gii\Module'
    ];

    $config['components']['cache'] = [
        'class' => 'yii\caching\DummyCache'
    ];
    $config['components']['mailer']['transport'] = [
        'class' => 'Swift_SmtpTransport',
        'host' => env('SMTP_HOST'),
        'port' => env('SMTP_PORT'),
    ];
}

return $config;
