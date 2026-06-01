<?php

$cache = [
    'class' => 'yii\caching\FileCache',
    'cachePath' => '@console/runtime/cache'
];

if (YII_ENV_DEV) {
    $cache = [
        'class' => 'yii\caching\DummyCache'
    ];
}

return $cache;
