<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 22.08.2017
 * Time: 9:45
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class YandexMapsAsset extends AssetBundle
{
    public $js = [
        'https://api-maps.yandex.ru/2.1/?lang=ru_RU',
        'js/yandex_maps.js',
        'https://api-maps.yandex.ru/2.1/?apikey=7af204d9-39f9-41bb-b6e1-9a88adb79cb9&lang=ru_RU',
    ];
}