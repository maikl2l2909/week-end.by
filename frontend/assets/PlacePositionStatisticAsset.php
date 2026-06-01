<?php

namespace frontend\assets;

class PlacePositionStatisticAsset extends \yii\web\AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/PlacePositionStatistic.js',
    ];

    public $depends = [
        \frontend\assets\FrontendAsset::class,
    ];
}
