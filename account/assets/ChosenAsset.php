<?php

namespace account\assets;

use yii\web\AssetBundle;
use backend\assets\BackendAsset;

class ChosenAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'chosen/chosen.jquery.js',
        'chosen/runner.js',
    ];
    
    public $css = [
        'chosen/bootstrap-chosen.css',
    ];
    
    public $depends = [
        AccountAsset::class,
    ];
}
