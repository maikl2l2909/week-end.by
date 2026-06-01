<?php
/* @var $this yii\web\View
 * @var $homestead common\models\Homestead
 * @var $modelBusiness common\models\Business
 * @var $blurClass string
 * @var $thisMonthViews integer Просмотры в текущем месяце
 * @var $homesteadComplaints array
 */

use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;
use frontend\assets\PropertyAsset;
use frontend\assets\ConversionAsset;
use frontend\assets\EkkoLightBoxAsset;
use yii\helpers\Url;

$this->title = $homestead->address;

PropertyAsset::register($this);
EkkoLightBoxAsset::register($this);
//begin open graph
if(iconv_strlen($homestead->description, 'UTF-8') > 600) {
    $description = strip_tags($homestead->description);
    $description = mb_substr($description, 0, 600);
    $description = rtrim($description, "!,.-");
    $description = substr($description, 0, strrpos($description, ' '));
    $description .= "…";
    Yii::$app->opengraph->description = $description;
} else {
    Yii::$app->opengraph->description = $homestead->description;
}

Yii::$app->opengraph->title = $homestead->business->city->name . ', ' . $homestead->address;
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

$this->registerCssFile(appendTimestamp('css/listing.css'), ['depends' => [FrontendAsset::class]]);
$this->registerJsFile(appendTimestamp('js/sticky_init.js'), ['depends' => [FrontendAsset::class]]);
$this->registerJsFile(appendTimestamp('js/phone_click.js'), ['depends' => [FrontendAsset::class]]);
$this->registerJsFile(appendTimestamp('js/complaint.js'), ['depends' => [FrontendAsset::class]]);
$this->registerLinkTag(['rel' => 'canonical', 'href' => Yii::$app->getHomeUrl() . '/' . $homestead->business->city->slug . '/kvartiry-na-sutki/' . $homestead->slug]);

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
                    center: [' . $homestead->lat . ', ' . $homestead->lng . '],
                    zoom: 13,
        
                }, {
                    searchControlProvider: "yandex#search"
                });
                
                myPlacemark = new ymaps.Placemark([' . $homestead->lat . ', ' . $homestead->lng . '], {
             
                    balloonContent: ""
                    });			
    
                myMap.geoObjects.add(myPlacemark);   
            }
       }
		
	', 3);

$this->registerCssFile(appendTimestamp('/css/homestead-listing.css'), [
    'depends' => FrontendAsset::class
]);

ConversionAsset::register($this);

// Если не задан в SEO-модуле
$this->title = 'Усадьба' . $homestead->address . ', г. ' . $homestead->business->city->name;
$defaultDescription = 'Сдается усадьба на сутки в ' . $homestead->business->city->prepositional . ' от хозяина по адресу ' . $homestead->address . ' для ' . $homestead->guests . ' гостей по цене ' . Yii::$app->formatter->asCurrency($homestead->price_per_house) . ' в сутки. Забронируйте прямо сейчас!';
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

    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8 card-container">
                <div class="mdc-layout-grid__inner">

                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                        <div class="xs-padding">
                            <div class="mdc-card" style="padding: 0">
                                <section style="padding: 1.5rem 1.5rem 1rem;">
                                    <div class="navigation" role="navigation">
                                        <a href="<?php echo Url::to(['homestead/city', 'citySlug' => $homestead->business->city->slug]) ?>">
                                            <button class="mdc-button" aria-label="Вернуться к списку жилья">
                                                <i class="material-icons mdc-button__icon" aria-hidden="true">arrow_back</i>
                                            </button>
                                            <div class="mdc-typography--subtitle2"><?php echo $homestead->business->city->name ?>: Смотреть все результаты</div>
                                        </a>
                                    </div>
                                    <h1 class="mdc-typography--headline5">
                                        <?php if (!empty($homestead->name)) {
                                            echo $homestead->name;
                                        } else {
                                            echo Html::encode($homestead->address);
                                        } ?>
                                    </h1>
                                    <div class="address mdc-typography--body2">
                                        <?php
                                        mb_internal_encoding("UTF-8");
                                        function mb_ucfirst($text) {
                                            return mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
                                        }
                                        echo mb_ucfirst($homestead->address);
                                        ?>
                                    </div>
                                </section>
                                <section style="border-top: solid 1px #dadce0; padding: .75rem 1.5rem; display: flex">
                                    <span class="material-icons" style="font-size: 18px; padding-right: 8px">supervisor_account</span>
                                    <span class="mdc-typography mdc-typography--body2">Спальных мест: <?= $homestead->guests ?></span>
                                </section>
                            </div>
                        </div>
                    </div>

                    <?php /* Вывод копии плавающего блока, если контент выстроен в одну колонку */ ?>
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12 hidden-lg">
                        <div class="mdc-card">
                            <?php require('ownerInfo.php'); ?>
                        </div>
                    </div>

                    <!-- АКЦИИ -->
                    <?php if (isset($businessPromos) && !empty($businessPromos)) { ?>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                            <div class="col-12 visible">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-title"><?= Yii::t('frontend', 'Promotions')?></div>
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
                                                        ], true) ?>" alt="<?= $businessPromo->title ?> <?= htmlspecialchars($homestead->address, ENT_QUOTES) ?>, <?= htmlspecialchars($homestead->business->city->name, ENT_QUOTES) ?>">
                                                    </div>
                                                    <div class="card-promo-description col-md-7">
                                                        <div class="card-promo-title col-md-12 card-title"><?= $businessPromo->title ?></div>
                                                        <div class="card-promo-text col-md-12"><?= $businessPromo->text ?></div>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                <?php } else { ?>
                                                    <div class="card-promo-description-no-photo col-md-12">
                                                        <div class="card-promo-title col-md-12 card-title"><?= $businessPromo->title ?></div>
                                                        <div class="card-promo-text col-md-12"><?= $businessPromo->text ?></div>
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
                    <!-- /АКЦИИ -->

                    <!-- СЛАЙДЕР -->
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                        <div class="col-12">
                            <div class="mdc-card">
                                <h2 class="mdc-typography--subtitle1">Фото</h2>
                                <?php if (!empty($video->link)) {
                                    $currentSlide = 0;
                                } else {
                                    if (count($modelBusiness->businessPhotos) > 1) {
                                        $currentSlide = 1;
                                    } else {
                                        $currentSlide = 0;
                                    }
                                } ?>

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

                                <?php if(count($modelBusiness->businessPhotos) > 0) { ?>
                                <div class="photoNumber">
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
                                        echo "<span>" . ($currentSlide + 1) . "</span> из " . count($modelBusiness->businessPhotos); ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- /СЛАЙДЕР -->

                    <!-- ОПИСАНИЕ -->
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                        <div class="col-12">
                            <div class="mdc-card">
                                <h2 class="mdc-typography--subtitle1">Информация о загородном доме</h2>
                                <div class="description-text mdc-typography--body2">
                                    <?= Yii::$app->formatter->asNtext($homestead->description); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /ОПИСАНИЕ -->

                </div>
            </div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                <div class="visible-lg" style="position: static;">
                    <div id="sticky" class="card">
                        <?php require('ownerInfo.php'); ?>
                    </div>
                </div>
            </div>

            <!-- КАРТА -->
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                <div class="map">
                    <div class="mdc-card">
                        <h2 class="mdc-typography--subtitle1">Местоположение</h2>
                        <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

