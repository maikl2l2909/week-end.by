<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 21.10.2019
 * Time: 12:42
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class LazyLoadAsset extends AssetBundle
{
    /**
     * @var string
     */
    public $basePath = '@webroot';
    /**
     * @var string
     */
    public $baseUrl = '@web';

    /**
     * @var array
     */
    public $css = [];

    /**
     * @var array
     */
    public $js = [
        'js/lazysizes.min.js',
    ];

    public $depends = [
        FrontendAsset::class,
    ];
}