<?php


namespace frontend\assets;


use yii\web\AssetBundle;

class OwlCarousel extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'css/owl.theme.default.min.css',
        'css/owl.carousel.min.css'
    ];

    public $js = [
        'js/owl.carousel.min.js',
        'js/owl.carusel.settings.js'
    ];

    public $depends = ['frontend\assets\FrontendAsset'];
}