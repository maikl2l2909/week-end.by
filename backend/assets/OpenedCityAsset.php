<?php

namespace backend\assets;

use yii\web\AssetBundle;

class OpenedCityAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'css/openedCity.css'
    ];
    public $js = [
        'js/openedCity.js'
    ];

    public $depends = [
        BackendAsset::class,
    ];
}
