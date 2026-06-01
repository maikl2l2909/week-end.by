<?php
/**
 * @var $this yii\web\View
 * @var $stomatology common\models\Stomatology
 * @var $modelBusiness common\models\Business
 * @var $blurClass string
 * @var $thisMonthViews integer
 */

use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;
use frontend\assets\PropertyAsset;
use frontend\assets\ConversionAsset;
use frontend\assets\EkkoLightBoxAsset;

$this->title = $stomatology->name;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $stomatology->city->name), 'url' => ['city/index', 'citySlug' => $stomatology->city->slug]];
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Stomatology'), 'url' => ['stomatology/city', 'citySlug' => $stomatology->city->slug]];
//$this->params['breadcrumbs'][] = $this->title;

PropertyAsset::register($this);
EkkoLightBoxAsset::register($this);
//begin open graph
if(iconv_strlen($stomatology->description, 'UTF-8') > 600) {
    $description = strip_tags($stomatology->description);
    $description = mb_substr($description, 0, 600);
    $description = rtrim($description, "!,.-");
    $description = substr($description, 0, strrpos($description, ' '));
    $description .= "…";
    Yii::$app->opengraph->description = $description;
} else {
    Yii::$app->opengraph->description = $stomatology->description;
}

Yii::$app->opengraph->title = 'Стоматология ' . $stomatology->name;
Yii::$app->opengraph->type = "website";
if (isset($modelBusiness->photos[0]['path'])) {
    Yii::$app->opengraph->image = Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $modelBusiness->photos[0]['path'],
        'w' => 416,
        'h' => 234,
        'fit' => 'crop'
    ], true);
}
//end open graph

$this->registerCssFile(appendTimestamp('css/listing.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/sticky_init.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/phone_click.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerLinkTag(['rel' => 'canonical', 'href' => Yii::$app->getHomeUrl() . '/' . $stomatology->business->city->slug . '/stomatology/' . $stomatology->slug]);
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
                    center: [' . $stomatology->lat . ', ' . $stomatology->lng . '],
                    zoom: 13,
        
                }, {
                    searchControlProvider: "yandex#search"
                });
                
                myPlacemark = new ymaps.Placemark([' . $stomatology->lat . ', ' . $stomatology->lng . '], {
             
                    balloonContent: ""
                    });			
    
                myMap.geoObjects.add(myPlacemark);   
            }
       }
		
	', 3);

ConversionAsset::register($this);

// Если не задан в SEO-модуле
$this->title = $stomatology->address . ', ' . $stomatology->business->city->name . ' - Стоматология - Weekend.by';
$defaultDescription = 'Стоматология в ' . $stomatology->business->city->prepositional . ' по адресу ' . $stomatology->address;
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], $setCanonical, $checkDb);
?>

<?php if ($modelBusiness->photos[0]['path']) { ?>
    <div class="cover-image-container <?= $blurClass ?>" style="background: url('<?= Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $modelBusiness->photos[0]['path'],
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <h1 style="margin: 0; padding: 0 0 30px 0;">
                                    <?php if(!empty($stomatology->name)) {
                                        echo $stomatology->name;
                                    } ?>
                                </h1>
                                <div><?php $stomatology->printLocation(); ?></div>
                                <?php if(!empty($stomatology->metro_station_id)) {
                                    echo '<div>Станция метро:' . $stomatology->metroStation->name . '</div>';
                                } ?>

                            </div>
                        </div>
                    </div>
                    <?php /* Вывод копии плавающего блока, если контент выстроен в одну колонку */ ?>
                    <div class="col-12 hidden-lg card">
                        <?php require('ownerInfo.php'); ?>
                    </div>
                    <hr class="delimiter">
                    <?php /**/ ?>
                    <!-- СЛАЙДЕР -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <?php \drmabuse\slick\SlickWidget::widget([
                                    'container' => '.single-item',
                                    'settings'  => [
                                        'slick' => [
                                            'adaptiveHeight' => true,
                                            'infinite' =>  true,
                                            'slidesToShow' => 1,
                                            'centerMode' => true,
                                            'centerPadding' => 600,
                                            'variableWidth' => true,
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

                                <?php if(count($modelBusiness->photos) > 0) { ?>
                                    <div class="photoNumber">
                                        <div class="slider single-item">
                                            <?php foreach ($modelBusiness->photos as $photo) { ?>
                                                <div>
                                                    <?php if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) { ?>
                                                        <img src="<?php echo Yii::$app->glide->createSignedUrl([
                                                            'glide/index',
                                                            'path' => $photo['path'],
                                                            // 'w' => 800
                                                        ], true) ?>">
                                                    <?php } else { ?>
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
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="slick-number">
                                            <?php \frontend\assets\SliderNumbersAssset::register($this);
                                            echo "<span>" . ((isset($currentSlide) ? $currentSlide : 0) + 1) . "</span> из " . count($modelBusiness->businessPhotos); ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- /СЛАЙДЕР -->

                    <!-- ОПИСАНИЕ -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="description-title">Описание</div>
                                <?= Yii::$app->formatter->asNtext($stomatology->description); ?>
                            </div>
                        </div>
                    </div>
                    <!-- /ОПИСАНИЕ -->
                </div>
                <div class="col-lg-4 visible-lg" style="position: static;">
                    <div id="sticky" class="card">
                        <?php require('ownerInfo.php'); ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 map">
                    <div class="card">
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
