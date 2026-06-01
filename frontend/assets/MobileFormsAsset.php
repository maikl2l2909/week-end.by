<?php
namespace frontend\assets;

use yii\web\AssetBundle;

class MobileFormsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $js = [
        'js/mobile-forms.js',
    ];

    public $depends = ['frontend\assets\FrontendAsset'];
}