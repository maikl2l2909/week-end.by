<?php
/**
 * Created by PhpStorm.
 * User: ryhor
 * Date: 18.11.2016
 * Time: 21:48
 */

namespace frontend\assets;


use yii\web\AssetBundle;

class SlickAsset extends AssetBundle
{
    public $sourcePath = '@bower/slick-carousel';
    public $css = [
        'slick/slick-theme.css'
    ];
    
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        'common\assets\Html5shiv',
        'common\assets\FontAsset',
        'drmabuse\slick\assets\SlickAssets',
    ];
}