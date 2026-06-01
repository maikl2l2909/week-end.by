<?php

namespace backend\assets;

use yii\web\AssetBundle;
use backend\assets\BackendAsset;

class GoogleAdWordsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/GoogleAdWords.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
