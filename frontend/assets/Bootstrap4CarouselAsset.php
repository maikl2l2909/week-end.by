<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;


class Bootstrap4CarouselAsset extends AssetBundle
{
    public $basePath = '@webroot';

    public $baseUrl = '@web';

    public $css = [
        '/css/_carousel-bootstrap4.scss',
        'position' => View::POS_BEGIN,
    ];

    public $js = [
        'js/dist-bootstrap4/util.js',
        'js/dist-bootstrap4/carousel.js',
        'position' => View::POS_END,
    ];

    public $depends = [
        FrontendAsset::class,
    ];
}
