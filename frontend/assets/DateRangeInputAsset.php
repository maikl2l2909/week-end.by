<?php

namespace frontend\assets;

use yii\web\AssetBundle;

class DateRangeInputAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/daterangeinput.js',
    ];
    
    public $depends = [
        'backend\assets\DateRangePickerAsset',
    ];
}
