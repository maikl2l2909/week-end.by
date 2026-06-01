<?php

namespace frontend\assets;

class PropertyPositionStatisticAsset extends \yii\web\AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/PropertyPositionStatistic.js',
    ];

    public $depends = [
        \frontend\assets\FrontendAsset::class,
    ];
}
