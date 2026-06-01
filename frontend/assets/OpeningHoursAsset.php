<?php

namespace frontend\assets;

use Yii;
use yii\web\AssetBundle;

class OpeningHoursAsset extends AssetBundle
{
    public $sourcePath = '@backend/web';
    
    public $js = ['js/opening-hours-time.js'];
    
    public $depends = ['frontend\assets\FrontendAsset'];
}
