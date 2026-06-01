<?php
/* @var $this yii\web\View
 * @var $property common\models\Property
 * @var $modelBusiness common\models\Business
 * @var $blurClass string
 * @var $thisMonthViews integer Просмотры в текущем месяце
 * @var $propertyComplaints array
 */

use common\assets\FontAwesome;
use drmabuse\slick\SlickWidget;
use frontend\assets\FrontendAsset;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;
use frontend\assets\PropertyAsset;
use frontend\assets\ConversionAsset;
use frontend\assets\EkkoLightBoxAsset;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = $property->address;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $property->city->name), 'url' => ['city/index', 'citySlug' => $property->city->slug]];
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Vacation rentals'), 'url' => ['property/city', 'citySlug' => $property->city->slug]];
//$this->params['breadcrumbs'][] = $this->title;

PropertyAsset::register($this);
EkkoLightBoxAsset::register($this);
\frontend\assets\PropertyPositionStatisticAsset::register($this);
//begin open graph
if(iconv_strlen($property->description, 'UTF-8') > 550) {
    $description = strip_tags($property->description);
    $description = mb_substr($description, 0, 550);
    $description = rtrim($description, "!,.-");
    $description = substr($description, 0, strrpos($description, ' '));
    $description .= "…";
    Yii::$app->opengraph->description = '🌆 ️' . $description
        . ' Подробности по телефону: ☎ '
        . $businessPhone[0]->phone;
} else {
    Yii::$app->opengraph->description = '🌆 ️' . $property->description
        . ' Подробности по телефону: ☎ '
        . $businessPhone[0]->phone;
}

Yii::$app->opengraph->title = $property->business->city->name . ', ' . $property->address;
Yii::$app->opengraph->type = "website";
if (isset($modelBusiness->businessPhotos[0]['path'])) {
    Yii::$app->opengraph->image = Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $modelBusiness->businessPhotos[0]['path'],
        'w' => 416,
        'h' => 234,
        'fit' => 'crop'
    ], true);
}
//end open graph

$this->registerCssFile(appendTimestamp('css/listing.css'), ['depends' => [FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/property-listing.css'), ['depends' => [
    FrontendAsset::class, FontAwesome::class
]]);
$this->registerJsFile(appendTimestamp('js/sticky_init.js'), ['depends' => [FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/phone_click.js'), ['depends' => [FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/complaint.js'), ['depends' => [FrontendAsset::className()]]);
$this->registerLinkTag(['rel' => 'canonical', 'href' => Yii::$app->getHomeUrl() . '/' . $property->business->city->slug . '/kvartiry-na-sutki/' . $property->slug]);

$this->registerJsFile('https://api-maps.yandex.ru/2.1/?lang=ru_RU');
$this->registerJs('
    var myMap,
        myPlacemark;
    
    if (typeof myMap === "undefined") {

        // Дождёмся загрузки API и готовности DOM.
        ymaps.ready(init);

        function init () {
            // Создание экземпляра карты и его привязка к контейнеру с
            // заданным id ("yandex-map").
            myMap = new ymaps.Map("yandex-map", {
                // При инициализации карты обязательно нужно указать
                // её центр и коэффициент масштабирования.
                center: [' . $property->lat . ', ' . $property->lng . '],
                zoom: 13,

            }, {
                searchControlProvider: "yandex#search"
            });

            myPlacemark = new ymaps.Placemark([' . $property->lat . ', ' . $property->lng . '], {

                balloonContent: ""
            });

            myMap.geoObjects.add(myPlacemark);
        }
    }
	', 3);

ConversionAsset::register($this);

// Если не задан в SEO-модуле
$roomCount = ($property->rooms == 100) ? 'Студия' : $property->rooms . '-комнатная квартира';
$this->title = $roomCount . ', ' . $property->address . ', г. ' . $property->business->city->name;
$defaultDescription = 'Сдается ' . $property->rooms . '-комнатная квартира на сутки в ' . $property->business->city->prepositional . ' от хозяина по адресу ' . $property->address . ' для ' . $property->guests . ' гостей по цене ' . Yii::$app->formatter->asCurrency($property->price) . ' в сутки. Забронируйте прямо сейчас!';
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], $setCanonical, $checkDb);
?>

<?php if (isset($modelBusiness->businessPhotos[0]['path'])) { ?>
    <div class="cover-image-container <?= $blurClass ?>" style="background: url('<?= Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $modelBusiness->businessPhotos[0]['path'],
        'w' => 1920,
        'h' => 1190,
        'fit' => 'crop'], true) ?>') no-repeat center; background-size: cover"></div>
<?php } else { ?>
    <!--Место для заглушки (если нужна будет)-->
<?php } ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="row" style="position: relative;">
                <div class="card-container col-lg-8">
                    <div class="col-12 xs-padding">
                        <div class="mdc-card" style="margin-bottom: 24px;">
                            <div class="card-content" style="padding: 0">
                                <section style="padding: 1.5rem 1.5rem 1rem;">
                                    <div class="navigation" role="navigation">
                                        <a href="<?php echo Url::to(['property/city', 'citySlug' => $property->business->city->slug]) ?>">
                                            <button class="mdc-button" aria-label="Вернуться к списку жилья">
                                                <i class="material-icons mdc-button__icon" aria-hidden="true">arrow_back</i>
                                            </button>
                                            <div class="mdc-typography--subtitle2"><?php echo $property->business->city->name ?>: Смотреть все результаты</div>
                                        </a>
                                    </div>
                                    <h1 class="mdc-typography--headline5" style="margin: 0;">
                                        <?php if (!empty($property->title)) {
                                            $metadataH1 = $property->title;
                                        } else {
                                            $metadataH1 = $roomCount . ', ' . Html::encode($property->address);
                                        }
                                        echo $metadataH1;
                                        ?>
                                    </h1>
                                    <div class="mdc-typography--body2" style="color: rgba(0, 0, 0, .54)">
                                        <div><?php $property->printLocation(); ?></div>
                                        <?php if (!empty($metroStations)) { ?>
                                            <div class="property-subtitle__metro" style="display: flex; align-items: center;">
                                                <img src="/img/Moscow-metro-logo.svg" style="width: 18px; height: 18px;" alt="Логотип метрополитена" title="метро">
                                                <div>
                                                    <?php $metroData = [];
                                                    foreach ($metroStations as $metroStation) {
                                                        $metroData [] = $metroStation->distance ? $metroStation->name . ' (' . number_format($metroStation->distance, 2, ',', ',') .' км)' : $metroStation->name;
                                                    }
                                                    echo implode(', ', $metroData);
                                                    ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </section>
                                <section style="border-top: solid 1px #dadce0; padding: .75rem 1.5rem; display: flex">
                                    <dl style="margin: 0; display: flex;">
                                        <dd style="display: flex; margin-right: 24px;">
                                            <span class="material-icons" style="font-size: 18px; padding-right: 8px">supervisor_account</span>
                                            <span class="mdc-typography mdc-typography--body2">Спальных мест:&nbsp;<?= $property->guests ?></span>
                                        </dd>
                                        <dd style="display: flex; margin-right: 10px; align-items: baseline;">
                                            <span class="fas fa-door-open" style="font-size: 14px; padding-right: 8px"></span>
                                            <span class="mdc-typography mdc-typography--body2"><?= ($property->rooms == 100) ? 'Студия' : 'Комнат: ' . $property->rooms ?></span>
                                        </dd>
                                    </dl>
                                </section>
                            </div>
                        </div>
                    </div>

                    <?php /* Вывод копии плавающего блока, если контент выстроен в одну колонку */ ?>
                    <div class="col-12 hidden-lg card mdc-card">
                        <?php require('ownerInfo.php'); ?>
                    </div>

                    <!-- АКЦИИ -->
                    <?php if(isset($businessPromos) && !empty($businessPromos)) { ?>
                        <div class="col-12 visible">
                            <div class="card mdc-card">
                                <div class="card-content">
                                    <div class="card-title mdc-typography--headline6"><?= Yii::t('frontend', 'Promotions')?></div>
                                    <?php foreach ($businessPromos as $businessPromo) { ?>
                                        <div class="box-promo">
                                            <?php if(isset($businessPromo->photos[0]['path'])) { ?>
                                                <div class="card-promo-photo col-md-5">
                                                    <img src="<?= Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $businessPromo->photos[0]['path'],
                                                        'w' => 537,
                                                        'h' => 302,
                                                        'fit' => 'crop'
                                                    ], true) ?>" alt="<?= $businessPromo->title ?> <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                                                </div>
                                                <div class="card-promo-description col-md-7">
                                                    <div class="card-promo-title col-md-12 card-title mdc-typography--headline6"><?= $businessPromo->title ?></div>
                                                    <div class="card-promo-text col-md-12"><?= $businessPromo->text ?></div>
                                                </div>
                                                <div class="clearfix"></div>
                                            <?php } else { ?>
                                                <div class="card-promo-description-no-photo col-md-12">
                                                    <div class="card-promo-title col-md-12 card-title mdc-typography--headline6"><?= $businessPromo->title ?></div>
                                                    <div class="card-promo-text col-md-12"><?= $businessPromo->text ?></div>
                                                </div>
                                                <div class="clearfix"></div>
                                            <? } ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- /АКЦИИ -->

                    <?php //Внедрение микроразметки для обьявления ?>
                    <div itemscope="" class="hidden" itemtype="http://schema.org/Product" style="visibility: hidden">
                        <span itemprop="name" class="hidden"><?= $metadataH1; ?></span>
                        <img itemprop="image" alt="Фото квартиры" class="hidden" src="<?= $modelBusiness->businessPhotos[0]->base_url . '/' . $modelBusiness->businessPhotos[0]->path; ?>" style="display:none;">
                        <p itemprop="description" class="hidden"><?= StringHelper::truncateWords(Yii::$app->formatter->format($defaultDescription, 'ntext'), 20); ?></p>
                        <p itemprop="mpn" class="hidden"><?= $property->slug; ?></p>
                        <div itemprop="offers" itemscope="" itemtype="http://schema.org/Offer">
                            <a href="<?= Yii::$app->request->getAbsoluteUrl(); ?>" itemprop="url"></a>
                            <span class="hidden" itemprop="priceCurrency">BYN</span>
                            <span itemprop="price"><?= $property->price; ?></span>
                            <span itemprop="availability" itemtype="http://schema.org/InStock"></span>
                        </div>
                    </div>

                    <!-- СЛАЙДЕР -->
                    <div class="col-12">
                        <div class="card mdc-card">
                            <div class="card-content photoNumber">
                                <?php if(!empty($video->link)) {
                                    $currentSlide = 0;
                                } else {
                                    if(count($modelBusiness->businessPhotos) > 1) {
                                        $currentSlide = 1;
                                    } else {
                                        $currentSlide = 0;
                                    }
                                } ?>
                                <?php SlickWidget::widget([
                                    'container' => '.single-item',
                                    'settings'  => [
                                        'slick' => [
                                            'adaptiveHeight' => true,
                                            'infinite' =>  true,
                                            'slidesToShow' => 1,
                                            'centerMode' => true,
                                            'centerPadding' => 600,
                                            'variableWidth' => true,
                                            'initialSlide' => $currentSlide,
                                            // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                                            // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                                            'responsive' => [
                                                [
                                                    'breakpoint'=> 768,
                                                    'settings'=> [
                                                        'arrows'=> false,
                                                        'centerMode'=> true,
                                                        'centerPadding'=> 40,
                                                        'slidesToShow'=> 3
                                                    ]
                                                ]
                                            ],
                                        ],
                                        // 'slickGoTo' => 3,
                                    ]
                                ]) ?>

                                <?php if (count($modelBusiness->businessPhotos) > 0) { ?>
                                    <div class="slider single-item">
                                        <?php if(!empty($video->link)) { ?>
                                            <div>
                                                <?= \lesha724\youtubewidget\Youtube::widget([
                                                    'video'=>$video->link,
                                                    'iframeOptions'=>[ /*for container iframe*/
                                                        'class'=>'youtube-video'
                                                    ],
                                                    'divOptions'=>[ /*for container div*/
                                                        'class'=>'youtube-video-div'
                                                    ],
                                                    'height'=>400,
                                                    'width'=>460,
                                                    'playerVars'=>[
                                                        /*https://developers.google.com/youtube/player_parameters?playerVersion=HTML5&hl=ru#playerapiid*/
                                                        /*	Значения: 0, 1 или 2. Значение по умолчанию: 1. Этот параметр определяет, будут ли отображаться элементы управления проигрывателем. При встраивании IFrame с загрузкой проигрывателя Flash он также определяет, когда элементы управления отображаются в проигрывателе и когда загружается проигрыватель:*/
                                                        'controls' => 1,
                                                        /*Значения: 0 или 1. Значение по умолчанию: 0. Определяет, начинается ли воспроизведение исходного видео сразу после загрузки проигрывателя.*/
                                                        'autoplay' => 0,
                                                        /*Значения: 0 или 1. Значение по умолчанию: 1. При значении 0 проигрыватель перед началом воспроизведения не выводит информацию о видео, такую как название и автор видео.*/
                                                        'showinfo' => 0,
                                                        /*Значение: положительное целое число. Если этот параметр определен, то проигрыватель начинает воспроизведение видео с указанной секунды. Обратите внимание, что, как и для функции seekTo, проигрыватель начинает воспроизведение с ключевого кадра, ближайшего к указанному значению. Это означает, что в некоторых случаях воспроизведение начнется в момент, предшествующий заданному времени (обычно не более чем на 2 секунды).*/
                                                        'start'   => 0,
                                                        /*Значение: положительное целое число. Этот параметр определяет время, измеряемое в секундах от начала видео, когда проигрыватель должен остановить воспроизведение видео. Обратите внимание на то, что время измеряется с начала видео, а не со значения параметра start или startSeconds, который используется в YouTube Player API для загрузки видео или его добавления в очередь воспроизведения.*/
                                                        'end' => 0,
                                                        /*Значения: 0 или 1. Значение по умолчанию: 0. Если значение равно 1, то одиночный проигрыватель будет воспроизводить видео по кругу, в бесконечном цикле. Проигрыватель плейлистов (или пользовательский проигрыватель) воспроизводит по кругу содержимое плейлиста.*/
                                                        'loop ' => 0,
                                                        /*тот параметр позволяет использовать проигрыватель YouTube, в котором не отображается логотип YouTube. Установите значение 1, чтобы логотип YouTube не отображался на панели управления. Небольшая текстовая метка YouTube будет отображаться в правом верхнем углу при наведении курсора на проигрыватель во время паузы*/
                                                        'modestbranding'=>  1,
                                                        /*Значения: 0 или 1. Значение по умолчанию 1 отображает кнопку полноэкранного режима. Значение 0 скрывает кнопку полноэкранного режима.*/
                                                        'fs'=>1,
                                                        /*Значения: 0 или 1. Значение по умолчанию: 1. Этот параметр определяет, будут ли воспроизводиться похожие видео после завершения показа исходного видео.*/
                                                        'rel'=>0,
                                                        'disablekb'=>0
                                                    ],
                                                ]); ?>
                                            </div>
                                        <? } ?>
                                        <?php foreach ($modelBusiness->businessPhotos as $photo) { ?>
                                            <div>
                                                <a href="<?= Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $photo['path'],
                                                    'fit' => 'crop'
                                                ], true) ?>" data-gallery="photo-gallery" data-toggle="lightboxGallery">
                                                    <img src="<?php echo Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $photo['path'],
                                                        // 'w' => 800
                                                    ], true) ?>">
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="slick-number">
                                        <?php \frontend\assets\SliderNumbersAssset::register($this);
                                        echo "<span>" . ($currentSlide + 1) . "</span> из " . count($modelBusiness->businessPhotos); ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- /СЛАЙДЕР -->

                    <!-- ОПИСАНИЕ -->
                    <div class="col-12">
                        <div class="card mdc-card">
                            <div class="card-content">
                                <div class="card-title mdc-typography--headline6"><?php echo Yii::t('common', 'Description') ?></div>
                                <div class="description-text">
                                    <?= Yii::$app->formatter->asNtext($property->description); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /ОПИСАНИЕ -->

                    <!-- ДРУГИЕ КВАРТИРЫ ЭТОГО ВЛАДЕЛЬЦА -->
                    <?php if($property->other_properties_status) { ?>
                        <?php if(count($otherProperties) > 0) { ?>
                            <div class="col-12 visible">
                                <div class="card mdc-card">
                                    <div class="card-content">
                                        <div class="card-title mdc-typography--headline6">Другие квартиры этого владельца</div>
                                        <?php SlickWidget::widget([
                                            'container' => '.promo-item',
                                            'settings'  => [
                                                'slick' => [
                                                    'adaptiveHeight' => true,
                                                    'dots' => true,
                                                    'infinite' =>  true,
                                                    'slidesToShow' => 1,
                                                    'centerMode' => false,
                                                    'centerPadding' => 600,
                                                    'variableWidth' => false,
                                                    'initialSlide' => 0,
                                                    'autoplay' => true,
                                                    'autoplaySpeed' => 6000,
                                                    // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                                                    // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                                                    'responsive' => [
                                                        [
                                                            'breakpoint'=> 768,
                                                            'settings'=> [
                                                                'arrows'=> false,
                                                                'centerMode'=> false,
                                                                'centerPadding'=> 40,
                                                                'slidesToShow'=> 1
                                                            ]
                                                        ]
                                                    ],
                                                ],
                                                // 'slickGoTo' => 3,
                                            ]
                                        ]) ?>

                                        <div class="slider promo-item">
                                            <?php foreach ($otherProperties as $otherProperty) { ?>
                                                <div>
                                                    <?php if(isset($otherProperty->business->photos[0]['path'])) { ?>
                                                        <div class="card-promo-photo col-md-5">
                                                            <?= \yii\helpers\Html::a("<img src=\"" . Yii::$app->glide->createSignedUrl([
                                                                    'glide/index',
                                                                    'path' => $otherProperty->business->photos[0]['path'],
                                                                    'w' => 537,
                                                                    'h' => 302,
                                                                    'fit' => 'crop'
                                                                ], true). "\" alt=\"Фотография отсутствует\">",
                                                                ['listing', 'slug' => $otherProperty->slug, 'citySlug' => $otherProperty->business->city->slug],
                                                                ['class' => 'count_clicks']
                                                            ) ?>

                                                        </div>
                                                        <div class="card-promo-description col-md-7">
                                                            <div class="card-promo-title col-md-12 h4 "><?= $otherProperty->address?></div>
                                                            <div class="card-promo-text col-md-12"><?= ($otherProperty->rooms == 100) ? 'Студия' : 'Комнат: ' . $otherProperty->rooms ?> · Спальных мест: <?= $otherProperty->guests?></div>
                                                            <div class="card-promo-text col-md-12"><?= Yii::$app->formatter->asCurrency($otherProperty->price) . '/сутки'?></div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                    <?php } else { ?>
                                                        <div class="card-promo-description-no-photo col-md-12">
                                                            <div class="card-promo-title col-md-12 h4 "><?= $otherProperty->address?></div>
                                                            <div class="card-promo-text col-md-12"><?= ($otherProperty->rooms == 100) ? 'Студия' : 'Комнат: ' . $otherProperty->rooms ?> · Спальных мест: <?= $otherProperty->guests?></div>
                                                            <div class="card-promo-text col-md-12"><?= Yii::$app->formatter->asCurrency($otherProperty->price) . '/сутки'?></div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                    <? } ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <!-- /ДРУГИЕ КВАРТИРЫ ЭТОГО ВЛАДЕЛЬЦА -->
                </div>
                <div class="col-lg-4 visible-lg" style="position: static;">
                    <div id="sticky" class="card mdc-card">
                        <?php require('ownerInfo.php'); ?>
                    </div>
                </div>
            </div>




                <!-- КАРТА -->
            <div class="row">
                <div class="col-md-12 map">
                    <div class="card mdc-card">
                        <span class="yandex-map-btn" style="margin: 10px; cursor: pointer; position: relative; top: 15px;left: 25px;">Яндекс Карты</span>
                        <div class="card-content">
                            <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- всплывающее окно для жалоб -->
<div class="modal fade" id="complaints-modal" tabindex="-1" role="dialog" aria-labelledby="complaints-modal" style="top: 250px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="complaints-title"><?= Yii::t('common', 'Would you like to report this ad?'); ?></h4>
            </div>
            <div class="modal-body">
                <?php foreach($propertyComplaints as $reportType => $complaintName) { ?>
                    <p>
                        <button class="btn btn-report btn-default"
                                data-business-id="<?= $property->business_id; ?>"
                                data-report-type="<?= $reportType; ?>"><?= $complaintName; ?></button>
                    </p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!-- / -->
