<?php
namespace frontend\assets;

use yii\web\AssetBundle;

class SliderNumbersAssset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = ['css\SliderNumbers.css'];

    public $js = ['js\SliderNumbers.js'];

    public $depends = ['frontend\assets\FrontendAsset'];
}