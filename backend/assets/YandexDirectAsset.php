<?php

namespace backend\assets;

use yii\web\AssetBundle;
use backend\assets\BackendAsset;

class YandexDirectAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/YandexDirect.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
