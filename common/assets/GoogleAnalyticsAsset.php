<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 8:16 PM
 */

namespace common\assets;

use yii\web\AssetBundle;

class GoogleAnalyticsAsset extends AssetBundle
{
    public $sourcePath = '@frontend/web/js/';
    public $js = [
        'https://www.googletagmanager.com/gtag/js?id=UA-91007918-1',
        'google-analytics.js'
    ];
    public $jsOptions = [
        'position' => \yii\web\View::POS_HEAD,
        'async' => true
    ];
}
