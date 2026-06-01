<?php
/* @var $this yii\web\View */
/* @var $city common\models\city */
/* @var $searchModel frontend\models\search\HomesteadSearch;  */
/* @var $homesteads common\models\Homestead */
/* @var $pagination $dataProvider->pagination */
/* @var $zoom \common\models\Zoom */

use drmabuse\slick\SlickWidget;
use frontend\assets\FrontendAsset;
use mirocow\yandexmaps\Canvas as YandexCanvas;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;
use frontend\assets\MobileFormsAsset;
$this->title = Yii::t('frontend', 'Vacation Homes');
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
//$this->params['breadcrumbs'][] = $this->title;

// $this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [FrontendAsset::className()]]);
// $this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [FrontendAsset::className()]]);
// $this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('/css/homestead-city-mobile.css'), [
    'depends' => FrontendAsset::class
]);
//\frontend\assets\LazyLoadAsset::register($this);

$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

// Если не задан в SEO-модуле
$this->title = (isset($seotoolsMetaData['title']) && !empty(trim($seotoolsMetaData['title']))) ?
    trim($seotoolsMetaData['title']) :
    'Усадьбы посуточно в ' . $city->prepositional . ' - снять усадьбу на сутки без посредников, недорого | Уикенд.бай';
$defaultDescription = (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) ?
    trim($seotoolsMetaData['description']) :
    'Аренда усадеб посуточно ' . $city->name . '. ' . 'Без посредников, прямые контактные данные хозяев. Здесь вы можете легко снять усадьбу на сутки в ' . $city->prepositional . '.';
$checkDb = true;
$setCanonical = false;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], $setCanonical, $checkDb);
$this->registerJsFile('/js/count_clicks.js', ['depends' => [\frontend\assets\FrontendAsset::class]]);
MobileFormsAsset::register($this);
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

    <div class="сol-xs-12" <?php echo $viewParam['listBtnActive']?> >

        <h1 class="mdc-typography--headline5">
            <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
                trim($seotoolsMetaData['h1_heading']) :
                "Загородные дома на сутки в " . $city->prepositional ?>
        </h1>

    </div>

    <div class="сol-xs-12" <?php echo $viewParam['listBtnActive']?> >

        <?php /*echo $this->render('_search', [
            'model' => $searchModel,
            'slug' => $city->slug,
            //'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'queryParams' => $queryParams,
        ]); */?>

        <?php echo $this->render('_filter', [
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'citySlug' => $city->slug,
            'categorySlug' => $category->name_eng,
        ]); ?>

        <?php echo $this->render('_sorting-mobile', [
            'model' => $searchModel,
            'citySlug' => $city->slug,
        ]); ?>

        <div class="mdc-layout-grid__inner">
            <?php SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
            <?php foreach ($homesteads as $homestead) { ?>
                <div class="listing mdc-layout-grid__cell">
                    <div class="mdc-card">
                        <a href="<?= Url::to(['listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug]) ?>"
                           target="_blank"
                           class="count_clicks" style="color: inherit" data-click_position="<?= $clickPositions[$homestead->id] ?>">
                            <div class="mdc-card__primary-action" tabindex="0">
                                <?php if(!empty($homestead->business->videos)) :?>
                                    <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                <?php endif; ?>
                            <?php if (isset($homestead->business->businessPhotos[0]['path'])) { ?>
                                <div class="images">
                                    <div class="slider">
                                        <?php foreach ($homestead->business->businessPhotos as $key => $photo) { ?>
                                            <div>
                                                <?php
                                                echo "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $homestead->business->businessPhotos[$key]['path'],
                                                        'w' => 537,
                                                        'h' => 302,
                                                        'fit' => 'crop',
                                                        'q' => 85,
                                                    ], true) . "'>";
                                                ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Загородный дом посуточно &mdash; <?= htmlspecialchars($homestead->address, ENT_QUOTES) ?>, <?= htmlspecialchars($homestead->business->city->name, ENT_QUOTES) ?>">
                            <?php } ?>
                            <div class="card__primary">
                                <h2 class="card__title mdc-typography mdc-typography--headline6"><?php echo $homestead->name ?></h2>
                                <h3 class="card__subtitle mdc-typography mdc-typography--subtitle2"><?= $homestead->address ?></h3>
                                <?php if (!empty($homestead->price_per_guests)) { ?>
                                    <span class="price"><?= $homestead->price_per_guests && $exchangeRate ?
                                            Yii::$app->formatter->asCurrency($homestead->price_per_guests / $exchangeRate) :
                                            Yii::$app->formatter->asCurrency($homestead->price_per_guests)
                                        ?></span>
                                <? } if (!empty($homestead->price_per_house)) { ?>
                                    <span class="price"><?= $homestead->price_per_house && $exchangeRate ?
                                            Yii::$app->formatter->asCurrency($homestead->price_per_house / $exchangeRate) :
                                            Yii::$app->formatter->asCurrency($homestead->price_per_house)
                                    ?></span>
                                <? } ?>
                            </div>
                            <div class="card__secondary mdc-typography mdc-typography--body2">
                                <span><?php echo 'Спальные места: ' . $homestead->guests ?></span>
                                <?php if ($homestead->description) { ?>
                                    <span style="display: flex; margin-top: 16px;">
                                        <?php echo strlen($homestead->description) >= 90
                                            ? substr($homestead->description, 0, strpos($homestead->description, ' ', 90)) . '...'
                                            : $homestead->description;
                                        ?>
                                    </span>
                                <?php } ?>
                            </div>
                        </div>
                        </a>
                        <div class="mdc-card__actions" style="position: relative;">
                            <div class="mdc-card__action-buttons">
                                <a href="<?php echo Url::to(['listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug]) ?>"
                                   class="mdc-button mdc-card__action mdc-card__action--button count_clicks link-wrapper"
                                   target="_blank" data-click_position="<?= $clickPositions[$homestead->id] ?>">
                                    <span class="mdc-button__label">Подробнее</span>
                                </a>
                            </div>
                            <div class="mdc-card__action-icons">
                                <button class="mdc-icon-button mdc-card__action mdc-card__action--icon mdc-ripple-upgraded--unbounded mdc-ripple-upgraded"
                                        aria-pressed="false"
                                        aria-label="Add to favorites"
                                        title="Add to favorites"
                                        style="--mdc-ripple-fg-size:28px; --mdc-ripple-fg-scale:1.71429; --mdc-ripple-left:10px; --mdc-ripple-top:10px;">
                                    <i class="material-icons mdc-icon-button__icon mdc-icon-button__icon--on">favorite</i>
                                    <i class="material-icons mdc-icon-button__icon">favorite_border</i>
                                </button>
                                <button class="mdc-icon-button material-icons mdc-card__action mdc-card__action--icon mdc-ripple-upgraded--unbounded mdc-ripple-upgraded"
                                        title="Share"
                                        data-mdc-ripple-is-unbounded="true"
                                        style="--mdc-ripple-fg-size:28px; --mdc-ripple-fg-scale:1.71429; --mdc-ripple-left:10px; --mdc-ripple-top:10px;">
                                    share
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="сol-xs-12">
        <div class="city-map col-xs-12" <?php echo $viewParam['mapBtnActive'] ?> >
            <?php echo YandexCanvas::widget([
                'htmlOptions' => [
                    'style' => 'width:100%; height: 100%;',
                ],
                'map' => $mapYandex,
            ]) ?>

        </div>
    </div>

<?php /*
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
                'label' => $propertyPhone->price . ' P',
                'icon' => $iconPhone,
                'zIndex' => ++$zIndexPhone
            ]);

            if (isset($propertyPhone->BusinessPhone->photos[0]['path'])) {
                $mapBalloonImgLinkPhone = Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $propertyPhone->BusinessPhone->photos[0]['path'],
                    'w' => 260,
                    'h' => 170,
                    'fit' => 'crop'
                ], true);
                $link_HTML_Phone .= '<div class="map_balloon_img"><img src="'. $mapBalloonImgLinkPhone .'" alt="'. $propertyPhone->address .'"></div>';
            }
            $link_HTML_Phone .= '<div class="h2 map_balloon_address">' . $propertyPhone->address . '<span class="paragraph-end"></span></div>';
            $link_HTML_Phone .= '<div class="map_balloon_rooms">Комнат: ' . $propertyPhone->rooms . ' · Спальных мест: ' . $propertyPhone->guests . '</div>';
            $link_HTML_Phone .= '<div class="map_balloon_price"><b>'. $propertyPhone->price .' Р</b></div>';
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
*/ ?>

<!-- Pagination -->
<div class='row pagination-hide'>
    <div class='col-sm-7' style="text-align: center;">
        <?= LinkPager::widget(['pagination' => $pagination]) ?>
    </div>
</div>
