<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 03.04.2018
 * Time: 10:10
 */

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;

class JivositeAccountAsset extends AssetBundle
{
    public $basePath = '@webroot';

    public $baseUrl = '@web';

    public $js = ['js/jivosite_account.js'];

    public $jsOptions = ['position' => View::POS_END];

    public $depends = [
        // 'frontend\assets\FrontendAsset'
    ];
}