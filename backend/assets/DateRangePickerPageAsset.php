<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 3:14 PM
 */

namespace backend\assets;

use yii\web\AssetBundle;

class DateRangePickerPageAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'css/daterangepicker.css'
    ];
    public $js = [
        'js/moment.min.js',
        'js/daterangepicker.js',
        'js/statisticPage.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
