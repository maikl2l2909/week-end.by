<?php

namespace frontend\assets;

class PropertySearchFormAsset extends \yii\web\AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/PropertySearchForm.js',
    ];
    
    public $depends = [
        \frontend\assets\FrontendAsset::class,
        \frontend\assets\CookieAsset::class,
    ];
}
