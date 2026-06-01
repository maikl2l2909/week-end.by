<?php

namespace frontend\assets;

class PlaceSearchFormAsset extends \yii\web\AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/PlaceSearchForm.js',
    ];
    
    public $depends = [
        \frontend\assets\FrontendAsset::class,
        \frontend\assets\CookieAsset::class,
    ];
}
