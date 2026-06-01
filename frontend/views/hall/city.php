<?php

use common\models\googlemapstemp\Marker;
use dosamigos\google\maps\LatLng;
use common\models\googlemapstemp\Map;
use dosamigos\google\maps\overlays\InfoWindow;
use dosamigos\google\maps\Event;
use dosamigos\google\maps\controls\StreetViewControlOptions;
use dosamigos\google\maps\controls\ZoomControlOptions;
use dosamigos\google\maps\controls\ControlPosition;

use common\models\ScaleMap;
use common\models\ScaleMapInterface;

$this->title = Yii::t('frontend', 'Banquet Halls');

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
//\frontend\assets\LazyLoadAsset::register($this);

//JivositeAsset::register($this);

// Canonical URL
$metadata = Yii::$app->seotools->getMeta(Yii::$app->seotools->getRoute());
$param = $metadata['route'];
Yii::$app->seotools->setCanonical($param);
?>
<div class="row">
    <div class="visible-xs">
        <div class="tab-1 col-xs-6 <?php echo $viewParam['tab1Active']; ?>">
            <span>Список</span>
        </div>
        <div class="tab-2 col-xs-6 <?php echo $viewParam['tab2Active']; ?>">
            <span>Карта</span>
        </div>

    </div>
</div>
<div class="row">

    <div class="listings col-sm-7" <?php echo $viewParam['listBtnActive']?> >
        <h1>
            <?php if (isset($metadata['h1_heading']) && !empty($metadata['h1_heading'])) {
                echo $metadata['h1_heading'];
            } else if (isset($city->h1_header) && $city->h1_header != '') {
                echo $city->h1_header;
            } else {
                echo Yii::t('frontend', 'Banquet Halls') . " в $city->prepositional";
            } ?>
        </h1>
        
        <div class="row">
            <?php foreach ($models as $model) {
                
                // карточка для заведений: рестораны и кафе
                if ($model instanceof \common\models\Place) { ?>
                    <?php $model->checkOpeningHours = $model->checkOpeningHours(); ?>
                    <div class="listing col-md-6 col-xlg-4">
                        <div class="thumbnail">
                            <?php if (isset($model->business->businessPhotos[0]['path'])) { ?>
                                <div class="images">
                                    <?php \drmabuse\slick\SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
                                    <div class="slider">
                                        <?php foreach ($model->business->businessPhotos as $key => $photo) { ?>
                                            <div>
                                                <?php
                                                $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $model->business->businessPhotos[$key]['path'],
                                                        'w' => 537,
                                                        'h' => 302,
                                                        'fit' => 'crop',
                                                        'q' => 85,
                                                    ], true) . "'>";
                                                ?>

                                                <?= \yii\helpers\Html::a($slidePhoto,
                                                    [
                                                        'hall/listing',
                                                        'citySlug' => $model->business->city->slug,
                                                        'hallSlug' => $model->slug,
                                                    ], [
                                                        'class' => 'count_clicks',
                                                        'data-id' => $model->id,
                                                        'data-position' => $model->clickPosition,
                                                        'title' => $model->name,
                                                        'target' => "_blank"
                                                    ]); ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <?= \yii\helpers\Html::a('',
                                    ['hall/listing', 'citySlug' => $model->business->city->slug, 'hallSlug' => $model->slug],
                                    ['class' => 'count_clicks', 'data-id' => $model->id, 'data-position' => $model->clickPosition, 'target' => "_blank"]
                                ) ?>
                                <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($model->address, ENT_QUOTES) ?>, <?= htmlspecialchars($model->business->city->name, ENT_QUOTES) ?>">
                            <?php } ?>
                            <div class="caption" style="position: relative">
                                <?= \yii\helpers\Html::a('',
                                    ['hall/listing', 'citySlug' => $model->business->city->slug, 'hallSlug' => $model->slug],
                                    ['class' => 'count_clicks link-wrapper', 'data-id' => $model->id, 'data-position' => $model->clickPosition, 'target' => "_blank"]
                                ) ?>
                                <div class="h2"><?= $model->name ?><span class="paragraph-end"></span></div>
                                <div class="h3"><i class="fa fa-map-marker" style="margin-right: 8px"></i><?= $model->address ?></div>
                                    <?php
                                    $total = count($model->cuisine);
                                    $counter = 0;
                                    ?>
                                    <?php if (isset($model->cuisine) && !empty($model->cuisine)) {?>
                                        <div class="h3"><?= Yii::t('frontend', 'Cuisine'); ?>:
                                        <?php foreach ($model->cuisine as $key => $cuisine) {
                                            $counter++;
                                            if ($counter == $total) {
                                                // делаем что-либо с последним элементом...
                                                echo $cuisine->name . '.';
                                            } else {
                                                // делаем что-либо с каждым элементом
                                                echo $cuisine->name . ', ';
                                            }
                                        } ?>
                                            <span class="paragraph-end"></span>
                                        </div>
                                    <? } else { ?>
                                        <div class="h3" style="visibility: hidden;">
                                            <?= Yii::t('frontend', 'Cuisine'); ?>: Не указана.
                                        </div>
                                    <? } ?>

                                <div class="time"><span class="glyphicon glyphicon-time" aria-hidden="true" style="color: rgb(51,51,51); position: relative; top: 2px;"></span> <?= $model->checkOpeningHours; ?></div>

                            </div>
                            <div class="card-footer" style="position: relative">
                                <?= \yii\helpers\Html::a('',
                                    ['hall/listing', 'citySlug' => $model->business->city->slug, 'hallSlug' => $model->slug],
                                    ['class' => 'count_clicks link-wrapper', 'data-id' => $model->id, 'data-position' => $model->clickPosition, 'target' => "_blank"]
                                ) ?>
                                <span class="btn" style="color: #337ab7;">
                                    Подробнее
                                </span>
                            </div>
                        </div>
                    </div>  
                <?php }
                // карточка для усадeб
                else if ($model instanceof \common\models\Homestead) { ?>
                <div class="listing col-md-6 col-xlg-4">
                    <div class="thumbnail">
                        <?php if (isset($model->business->businessPhotos[0]['path'])) { ?>
                            <?= \yii\helpers\Html::a('',
                                ['hall/listing', 'hallSlug' => $model->slug, 'citySlug' => $model->business->city->slug],
                                ['class' => 'count_clicks', 'target' => "_blank"]
                            ) ?>
                            <img class="lazy-load" src="<?= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $model->business->businessPhotos[0]['path'],
                                'w' => 537,
                                'h' => 302,
                                'fit' => 'crop',
                                'q' => 85,
                            ], true) ?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($model->address, ENT_QUOTES) ?>, <?= htmlspecialchars($model->business->city->name, ENT_QUOTES) ?>">
                        <?php } else { ?>
                            <?= \yii\helpers\Html::a('',
                                ['hall/listing', 'hallSlug' => $model->slug, 'citySlug' => $model->business->city->slug],
                                ['class' => 'count_clicks', 'target' => "_blank"]
                            ) ?>
                            <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($model->address, ENT_QUOTES) ?>, <?= htmlspecialchars($model->business->city->name, ENT_QUOTES) ?>">
                        <?php } ?>
                        <div class="caption">
                            <div class="h2 address"><?= $model->address ?><span class="paragraph-end"></span></div>
                            <!--<div class="rooms">
                                <?php /*echo 'Спальных мест: ' . $homestead->guests */?>
                            </div>-->
                            <?php if(!empty($model->price_per_guests)) { ?>
                                <span class="price"><?= Yii::$app->formatter->asCurrency($model->price_per_guests) ?></span>
                            <? } ?>
                            <?php if(!empty($model->price_per_house)) { ?>
                                <span class="price"><?= Yii::$app->formatter->asCurrency($model->price_per_house) ?></span>
                            <? } ?>
                        </div>
                        <div class="card-footer">
                            <span class="btn">
                                <?= \yii\helpers\Html::a('Подробнее', ['hall/listing', 'hallSlug' => $model->slug, 'citySlug' => $model->business->city->slug]) ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php }
            } ?>
        </div>
    </div>
    <div class="city-map col-sm-5" <?php echo $viewParam['mapBtnActive'] ?> >
        <?php
        
        $cityCoord = new LatLng(['lat' => $city->lat, 'lng' => $city->lng ]);
        $zIndex = 0;
        $map = new Map([
            'center' => $cityCoord,
            'zoom' => ScaleMap::getZoom(ScaleMapInterface::BANQUET_HALL),
            'streetViewControl' => true,
            'streetViewControlOptions' => new StreetViewControlOptions([
                'position' => ControlPosition::TOP_RIGHT,
            ]),
            'zoomControl' => true,
            'zoomControlOptions' => new ZoomControlOptions([
                'position' => ControlPosition::TOP_RIGHT,
            ]),
        ]);
        // Создаём маркеры.
        foreach ($models as $model) {
            $link_HTML = '';
            $coord = new LatLng(['lat' => $model->lat, 'lng' => $model->lng]);
            $marker = new Marker([
                'position' => $coord,
                'title' => $model->name,
                'zIndex' => ++$zIndex,
                // 'icon' => $icon
            ]);

            if (isset($model->business->businessPhotos[0]['path'])) {
                $mapBalloonImgLink = Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $model->business->businessPhotos[0]['path'],
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop',
                    'q' => 85,
                ], true);
                $link_HTML .= '<div class="map_balloon_img"><img src="'. $mapBalloonImgLink .'" alt="'. $model->address .'"></div>';
            }
            $link_HTML .= '<div class="h2 map_balloon_name">' . $model->name . '<span class="paragraph-end"></span></div>';
            $link_HTML .= '<div class="map_balloon_address">' . $model->address . '</div>';
            
            if ( isset($model->checkOpeningHours) ) {
                $link_HTML .= '<div class="map_balloon_time">' . $model->checkOpeningHours . '</div>';
            }
            
            $marker->attachInfoWindow(
                new InfoWindow([
                    'content' => '<div class="box-infowindow">' . \yii\helpers\Html::a($link_HTML, ['hall/listing', 'hallSlug' => $model->slug, 'citySlug' => $model->business->city->slug], ['class' => 'map_balloon_link']) . '</div>'
                ])
            );
            $map->addOverlay($marker);
        }
        // Проценты задаются именно так
        $map->width = 100 . '%';
        $map->height = 100 . '%';
        $map->options['scrollwheel'] = false;

        $event_JS = "
            gmap0infoWindow.close();
        ";
        $event = new Event(["trigger"=>"click", "js"=>$event_JS]);
        $map->addEvent($event);
        echo $map->display();

        ?>
    </div>
</div>

<!-- Pagination -->
<div class='row pagination-hide'>
    <div class='col-sm-7' style="text-align: center;">
        <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?>
    </div>
</div>
