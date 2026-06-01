<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 3:14 PM
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class PhoneAsset extends AssetBundle
{
    //public $basePath = '@webroot';
    //public $baseUrl = '@web';
    
    public $sourcePath = '@backend/web';
    
    public $css = [];
    public $js = [
        'js/addPhone.js'
    ];

    public $depends = [
        'yii\web\YiiAsset',
        //'common\assets\AdminLte',
        'common\assets\Html5shiv'
    ];
}
