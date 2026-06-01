<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 27.09.2017
 * Time: 15:51
 */

namespace backend\assets;

use yii\web\AssetBundle;

class GridReservationTableAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [];

    public $js = [
        'js/gridReservationTable.js'
    ];

    public $depends = [
        BackendAsset::class,
    ];
}