<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 8:16 PM
 */

namespace common\assets;

use yii\web\AssetBundle;

class YandexMetricaAsset extends AssetBundle
{
    public $sourcePath = '@frontend/web/js/';
    public $js = [
        'yandex-metrica.js'
    ];
    public $jsOptions = ['position' => \yii\web\View::POS_HEAD];
}
