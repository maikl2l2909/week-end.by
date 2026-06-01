<?php
/* @var $this View */

use frontend\assets\FrontendAsset;
use yii\web\View;

$this->registerJsFile('https://api-maps.yandex.ru/2.1/?load=Map,package.search&apikey=' . env('YANDEX_MAP_API_KEY') . '&lang=ru_RU');
$this->registerJsFile(appendTimestamp('/js/city-yandex-map.js'), ['depends' => [FrontendAsset::class]]);

// выгружаем данные в скрипт
$placemarkData = json_encode($placemarkData);
$centerMapPosition = json_encode($centerMapPosition);
$cityZoom = json_encode((int)$cityZoom);

$this->registerJsVar('centerMapPosition', $centerMapPosition);
$this->registerJsVar('cityZoom', $cityZoom);
$this->registerJsVar('placemarkData', $placemarkData);
?>

<div class="map-dynamic" id="map-dynamic"></div>
