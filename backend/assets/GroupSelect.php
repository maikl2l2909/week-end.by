<?php

namespace backend\assets;

use yii\web\AssetBundle;

class GroupSelect extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = ['js/filter-links-form.js'];
    
    public $depends = ['backend\assets\BackendAsset'];
}
