<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 3:14 PM
 */

namespace backend\assets;

use yii\web\AssetBundle;

class DateRangePickerAsset extends AssetBundle
{
    //public $basePath = '@webroot';
    //public $baseUrl = '@web';
    public $sourcePath = '@backend/web';

    public $css = [
        'css/daterangepicker.css'
    ];
    public $js = [
        'js/moment.min.js',
        'js/daterangepicker.js',
        'js/statistic.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
