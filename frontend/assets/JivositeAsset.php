<?php

namespace frontend\assets;

use yii\web\AssetBundle;

class JivositeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = ['js/jivosite.js'];
    
    public $depends = ['frontend\assets\FrontendAsset'];
}
