<?php

use common\models\City;
use common\models\Hotel;
use frontend\assets\FrontendAsset;
use mirocow\yandexmaps\Canvas as YandexCanvas;
use mirocow\yandexmaps\Map;
use yii\web\View;



/* @var $this View */
/* @var $city array|City|null */
/* @var $hotels array|Hotel */
/* @var $yandexMap Map */

$this->registerCssFile(appendTimestamp('/css/city-grid-and-map.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="mdc-layout-grid__inner">
    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8">
        <h1 class="mdc-typography mdc-typography--headline5"><?= $header ?></h1>
        <div class="mdc-layout-grid__inner">
            <?php foreach ($hotels as $hotel) { ?>
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php echo $this->render('/hotel/_card', [
                        'model' => $hotel,
                        'city' => $city,
                    ]) ?>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
        <div class="city-map col-lg-4" <?php /*echo $viewParam['mapBtnActive'] */?>>
            <?php echo YandexCanvas::widget([
                'htmlOptions' => ['style' => 'width: 100%; height: 100%;'],
                'map' => $yandexMap,
            ]); ?>
        </div>
    </div>
</div>