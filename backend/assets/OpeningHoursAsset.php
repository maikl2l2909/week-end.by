<?php

namespace backend\assets;

use yii\web\AssetBundle;

class OpeningHoursAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = ['js/opening-hours-time.js'];
    
    public $depends = ['backend\assets\BackendAsset'];
}
