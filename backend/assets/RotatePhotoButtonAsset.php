<?php
namespace backend\assets;
use yii\web\AssetBundle;

class RotatePhotoButtonAsset extends AssetBundle
{
    public $sourcePath = '@backend/web';

    public $css = [
        'css/add_rotate.css'
    ];
    public $js = [
        'js/add_rotate.js'
    ];

    public $depends = [
        \yii\web\JqueryAsset::class
    ];
}
