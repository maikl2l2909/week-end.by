<?php
/* @var $this yii\web\View */
/* @var $cityDistrictsAndNeighbourhoods */
/* @var $city common\models\city */
/* @var $searchModel frontend\models\search\StomatologySearch;  */
/* @var $stomatologies common\models\stomatology */
/* @var $pagination $dataProvider->pagination */
/* @var $zoom \common\models\Zoom */

use common\models\googlemapstemp\Marker;//Используем временный файл
use common\models\Business;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\InfoWindow;
use dosamigos\google\maps\overlays\Icon;
use dosamigos\google\maps\Size;
use dosamigos\google\maps\Event;

use common\models\ScaleMap;
use common\models\ScaleMapInterface;
use mirocow\yandexmaps\Canvas as YandexCanvas;

$this->title = Yii::t('frontend', 'Stomatology');
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
//$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
//\frontend\assets\LazyLoadAsset::register($this);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => Yii::$app->getHomeUrl() . '/' . $city->slug . '/' . 'stomatology']);
$this->registerJs('
    $(".count_clicks").click(function(){
       Cookies.set("redirect", true);
    })
');
?>
<div class="row">
    <div class="visible-xs">
        <div class="tab-1 col-xs-6 tab-active">
            <span>Список</span>
        </div>
        <div class="tab-2 col-xs-6">
            <span>Карта</span>
        </div>

    </div>
</div>
<div class="row">
    <div class="listings col-md-12 col-lg-8">
        <h1>Стоматологии в <?= $city->prepositional ?></h1>
        <div class="row">
            <div class="col-md-12">
                <?php //echo $this->render('_search', ['model' => $searchModel, 'slug' => $city->slug]); ?>
            </div>
        </div>
        <div class="row">
            <?php \drmabuse\slick\SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
            <?php foreach ($stomatologies as $stomatology) { ?>
                <div class="listing col-sm-6 col-xlg-4">
                    <div class="thumbnail">
                        <? $modelBusiness = Business::find()->where(['category_id' => Business::CATEGORY_STOMATOLOGY, 'business_object_id' => $stomatology->id])->one(); ?>
                        <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                            <div class="images">
                                <div class="slider">
                                    <?php foreach ($stomatology->business->businessPhotos as $key => $photo) { ?>
                                        <div>
                                            <?php
                                            $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $stomatology->business->businessPhotos[$key]['path'],
                                                    'w' => 537,
                                                    'h' => 302,
                                                    'fit' => 'crop',
                                                    'q' => 85,
                                                ], true) . "'>";
                                            ?>

                                            <?= \yii\helpers\Html::a($slidePhoto,
                                                ['listing', 'slug' => $stomatology->slug, 'citySlug' => $stomatology->business->city->slug],
                                                ['class' => 'count_clicks', 'target' => "_blank"]); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } else { ?>
                            <?= \yii\helpers\Html::a('',
                                ['listing', 'slug' => $stomatology->slug, 'citySlug' => $stomatology->business->city->slug],
                                ['class' => 'count_clicks']
                            ) ?>
                            <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($stomatology->address, ENT_QUOTES) ?>, <?= htmlspecialchars($stomatology->business->city->name, ENT_QUOTES) ?>">
                        <?php } ?>
                        <div class="caption" style="position: relative">
                            <?= \yii\helpers\Html::a('',
                                ['listing', 'slug' => $stomatology->slug, 'citySlug' => $stomatology->business->city->slug],
                                ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                            <div class="h2"><?= $stomatology->name ?><span class="paragraph-end"></span></div>
                            <div class="h3 address"><?= $stomatology->address ?></div>
                        </div>
                        <div class="card-footer" style="position: relative">
                            <?= \yii\helpers\Html::a('',
                                ['listing', 'slug' => $stomatology->slug, 'citySlug' => $stomatology->business->city->slug],
                                ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                            <span class="btn" style="color: #337ab7;">
                                Подробнее
                            </span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="city-map col-lg-4">
        <?php echo YandexCanvas::widget([
            'htmlOptions' => [
                'style' => 'width:100%; height: 100%;',
            ],
            'map' => $mapYandex,
        ]) ?>
    </div>
    <div class="city-map-phone col-sm-5">
        <?php
        //временный вывод карты
        $cityCoordPhone = new LatLng(['lat' => $city->lat, 'lng' => $city->lng ]);
        $zIndexPhone = 0;
        $mapPhone = new Map([
            'center' => $cityCoordPhone,
            'zoom' => $city->zoom,
        ]);
        // Создаём маркеры.
        foreach ($models as $propertyPhone) {
            $modelBusinessPhone = Business::find()->where(['category_id' => Business::CATEGORY_PROPERTY, 'business_object_id' => $propertyPhone->id])->one();

            $link_HTML_Phone = '';
            $coordPhone = new LatLng(['lat' => $propertyPhone->lat, 'lng' => $propertyPhone->lng]);
            $iconSizePhone = new Size(['width' => '70', 'height' => '45']);
            $iconPhone = new Icon([
                'scaledSize' => $iconSizePhone,
                'url' => '/img/point.png'
            ]);
            $markerPhone = new Marker([
                'position' => $coordPhone,
                'title' => $propertyPhone->address,
                //'label' => $propertyPhone->price . ' P',
                //'icon' => $iconPhone,
                'zIndex' => ++$zIndexPhone
            ]);

            if (isset($modelBusinessPhone->photos[0]['path'])) {
                $mapBalloonImgLinkPhone = Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $modelBusinessPhone->photos[0]['path'],
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true);
                $link_HTML_Phone .= '<div class="map_balloon_img"><img src="'. $mapBalloonImgLinkPhone .'" alt="'. $propertyPhone->address .'"></div>';
            }
            $link_HTML_Phone .= '<div class="h2 map_balloon_address">' . $propertyPhone->address . '<span class="paragraph-end"></span></div>';
            $markerPhone->attachInfoWindow(
                new InfoWindow([
                    'content' => '<div class="box-infowindow">' . \yii\helpers\Html::a($link_HTML_Phone, ['listing', 'slug' => $propertyPhone->slug, 'citySlug' => $propertyPhone->business->city->slug], ['class' => 'map_balloon_link']) . '</div>'
                ])
            );
            $mapPhone->addOverlay($markerPhone);
        }
        // Проценты задаются именно так
        $mapPhone->width = 100 . '%';
        $mapPhone->height = 100 . '%';
        $mapPhone->options['scrollwheel'] = false;

        $event_JS_Phone = "
            gmap0infoWindow.close();
        ";
        $eventPhone = new Event(["trigger"=>"click", "js"=>$event_JS_Phone]);
        $mapPhone->addEvent($eventPhone);
        echo $mapPhone->display();

        ?>
    </div>
</div>

<!-- Pagination -->
<div class='row pagination-hide'>
    <div class='col-sm-7' style="text-align: center;">
        <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?>
    </div>
</div>
