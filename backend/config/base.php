<?php
return [
    'id' => 'backend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => [
        \common\bootstrap\MetrikaSetup::class,
        \common\bootstrap\AdWordsSetup::class,
        \common\bootstrap\DirectSetup::class,
    ],
    'components' => [
        'urlManager' => require(__DIR__.'/_urlManager.php'),
        'frontendCache' => require(Yii::getAlias('@frontend/config/_cache.php'))
    ],
];
