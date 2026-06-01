<?php
/* @var $this yii\web\View
 * @var $place common\models\Place
 * @var $modelBusiness common\models\Business
 * @var $model common\models\TableReservation
 * @var $blurClass string
 * @var $thisMonthViews integer
 * @var $businessPhone common\models\BusinessPhone
 */

use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\overlays\InfoWindow;
use common\models\MenuSection;
use common\models\MenuItem;
use common\models\MenuPortion;
use yii\helpers\Html;
use frontend\assets\PropertyAsset;
use frontend\assets\ConversionAsset;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use frontend\assets\EkkoLightBoxAsset;

$this->title = $place->name;
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $place->city->name), 'url' => ['city/index', 'citySlug' => $place->city->slug]];
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Cafes and Restaurants'), 'url' => ['place/city', 'citySlug' => $place->city->slug]];
//$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('css/listing.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/place-listing.css'), ['depends' => [\frontend\assets\FrontendAsset::class]]);
$this->registerJsFile(appendTimestamp('js/sticky_init.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerJsFile(appendTimestamp('js/phone_click.js'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerLinkTag(['rel' => 'canonical', 'href' => Yii::$app->getHomeUrl() . '/' . $place->business->city->slug . '/kafe-i-restorany/' . $place->slug]);
$this->registerCssFile('/css/ownerInfo.css');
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
                    center: [' . $place->lat . ', ' . $place->lng . '],
                    zoom: 13,
        
                }, {
                    searchControlProvider: "yandex#search"
                });
                
                myPlacemark = new ymaps.Placemark([' . $place->lat . ', ' . $place->lng . '], {
             
                    balloonContent: ""
                    });			
    
                myMap.geoObjects.add(myPlacemark);   
            }
       }
		
	', 3);

PropertyAsset::register($this);
ConversionAsset::register($this);
EkkoLightBoxAsset::register($this);
\frontend\assets\PlacePositionStatisticAsset::register($this);

//begin open graph
if (iconv_strlen($place->description, 'UTF-8') > 550) {
    $description = strip_tags($place->description);
    $description = mb_substr($description, 0, 550);
    $description = rtrim($description, "!,.-");
    $description = substr($description, 0, strrpos($description, ' '));
    $description .= "…";
    if (isset($businessPhone[0]->phone)){
        Yii::$app->opengraph->description = '🍽️' . $description
            . ' Подробности по телефону: ☎ '
            . $businessPhone[0]->phone;
    } else {
        Yii::$app->opengraph->description = '🍽️' . $description;
    }
} else {
    if (isset($businessPhone[0]->phone)) {
        Yii::$app->opengraph->description = '🍽️' . $place->description
            . ' Подробности по телефону: ☎ '
            . $businessPhone[0]->phone;
    } else {
        Yii::$app->opengraph->description = '🍽️' . $place->description;
    }
}

Yii::$app->opengraph->title = $place->name;
Yii::$app->opengraph->type = "website";
if (isset($modelBusiness->photos[0]['path'])) {
    Yii::$app->opengraph->image = Yii::$app->glide->createSignedUrl([
        'glide/index',
        'path' => $modelBusiness->businessPhotos[0]['path'],
        'w' => 416,
        'h' => 234,
        'fit' => 'crop'
    ], true);
}
//end open graph

// Если не задан в SEO-модуле
$this->title = $place->name . ' - ' . $place->address . ', г. ' . $place->business->city->name . ' - Weekend.by';
$defaultDescription = '';
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription
], $setCanonical, $checkDb);


$openingHours = $modelBusiness->openingHours->toArray();

$openingHoursData = [
    'Monday'    => [$openingHours['mon_from'], $openingHours['mon_to']],
    'Tuesday'   => [$openingHours['tue_from'], $openingHours['tue_to']],
    'Wednesday' => [$openingHours['wed_from'], $openingHours['wed_to']],
    'Thursday'  => [$openingHours['thu_from'], $openingHours['thu_to']],
    'Friday'    => [$openingHours['fri_from'], $openingHours['fri_to']],
    'Saturday'  => [$openingHours['sat_from'], $openingHours['sat_to']],
    'Sunday'    => [$openingHours['sun_from'], $openingHours['sun_to']],
];

$openingHoursDaysOff = [
    'Monday'    => $openingHours['mon_off'],
    'Tuesday'   => $openingHours['tue_off'],
    'Wednesday' => $openingHours['wed_off'],
    'Thursday'  => $openingHours['thu_off'],
    'Friday'    => $openingHours['fri_off'],
    'Saturday'  => $openingHours['sat_off'],
    'Sunday'    => $openingHours['sun_off'],
];

$russianDayNames = [
    'Monday'    => 'Пн',
    'Tuesday'   => 'Вт',
    'Wednesday' => 'Ср',
    'Thursday'  => 'Чт',
    'Friday'    => 'Пт',
    'Saturday'  => 'Сб',
    'Sunday'    => 'Вс',
];

// Значения по умолчанию для полей формы бронирования
$cookies = Yii::$app->request->cookies;

$model->user_name = $cookies->getValue('smsform-user_name');
$model->user_phone = $cookies->getValue('smsform-user_phone', '+375');
$model->reservation_date = $cookies->getValue('smsform-reservation_date');
$model->guests = $cookies->getValue('smsform-guests');
// -----------------------------------------------------------------------

// Значение по умолчанию для "Гостей"
$model->guests = 2;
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
                <div class="col-xs-12 hidden-lg">
                    <div class="card">
                        <?php require('placeInfo.php'); ?>
                    </div>
                </div>
            </div>

            <div class="row" style="position: relative;">

                <div class="col-lg-4 lg_float_right" style="position: static;">
                    <div id="sticky" class="card">
                        <div class="card-content">
                            <?php // Показываем телефоны наших менеджеров для обработки бронирований только для позиций 1200
                            if ($place->position == 1200) {
                                // Телефоны должны быть указаны в .env
                                if (env('RESERVATION_PHONE_MTS') || env('RESERVATION_PHONE_VELCOM')) { ?>
                                    <span><?= Yii::t('common', 'Reservation'); ?></span>
                                    <?php if (env('RESERVATION_PHONE_MTS')) { ?>
                                        <div class="phone">
                                        <span class="phone_inner_wrap">
                                        <?= substr(env('RESERVATION_PHONE_MTS'), -13, 4) . " " . substr(env('RESERVATION_PHONE_MTS'), -9, 2) . " " . substr(env('RESERVATION_PHONE_MTS'), -7, 3) . "-" . substr(env('RESERVATION_PHONE_MTS'), -4, 2) . "-" . substr(env('RESERVATION_PHONE_MTS'), -2); ?>
                                            <span class="phone_blur"><a href="#" class="show_phones"
                                                                        data-hiden-btn="true"
                                                                        data-id="<?= $place->business_id; ?>"
                                                                        onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">... Показать номер</a></span>
                                        </span>
                                        </div>
                                    <?php } ?>
                                    <?php if (env('RESERVATION_PHONE_VELCOM')) { ?>
                                        <div class="phone">
                                        <span class="phone_inner_wrap">
                                        <?= substr(env('RESERVATION_PHONE_VELCOM'), -13, 4) . " " . substr(env('RESERVATION_PHONE_VELCOM'), -9, 2) . " " . substr(env('RESERVATION_PHONE_VELCOM'), -7, 3) . "-" . substr(env('RESERVATION_PHONE_VELCOM'), -4, 2) . "-" . substr(env('RESERVATION_PHONE_VELCOM'), -2); ?>
                                            <span class="phone_blur"><a href="#" class="show_phones"
                                                                        data-hiden-btn="true"
                                                                        data-id="<?= $place->business_id; ?>"
                                                                        onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">... Показать номер</a></span>
                                        </span>
                                        </div>
                                    <?php } ?>
                                    <hr class="delimiter" style="margin: 10px 0;">
                                <?php }
                            } ?>
                            <? if($place->fix_phone) { ?>
                                <div class="phone">
                                    <span class="phone_inner_wrap">
                                        <?= substr($place->our_phone,-13,4)." ".substr($place->our_phone,-9,2)." ".substr($place->our_phone,-7,3)."-".substr($place->our_phone,-4,2)."-".substr($place->our_phone,-2); ?>
                                        <span class="phone_blur"><a href="#" class="show_phones" data-hiden-btn="true" data-id="<?= $place->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">... Показать номер</a></span>
                                    </span>
                                </div>
                            <? } else { ?>
                                <? foreach ($businessPhone as $modelPhone) { ?>
                                    <div class="phone">
                                        <span class="phone_inner_wrap">
                                            <? if (iconv_strlen($modelPhone->phone) < 7) { ?>
                                                <?= $modelPhone->phone; ?>
                                                <span class="phone_blur phone_blur_position"><a href="#" class="show_phones" data-hiden-btn="true" data-id="<?= $place->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">..Показать номер</a></span>
                                            <? } else { ?>
                                                <?= substr($modelPhone->phone, -13, 4) . " " . substr($modelPhone->phone, -9, 2) . " " . substr($modelPhone->phone, -7, 3) . "-" . substr($modelPhone->phone, -4, 2) . "-" . substr($modelPhone->phone, -2); ?>
                                                <span class="phone_blur"><a href="#" class="show_phones" data-hiden-btn="true" data-id="<?= $place->business_id ;?>" onclick="goog_report_conversion ('#'); yaCounter42383329.reachGoal('click_show_phone');">... Показать номер</a></span>
                                            <? }?>
                                        </span>
                                    </div>
                                <? } ?>
                            <? } ?>

                            <?php if($businessViberPhone || $businessWhatsAppPhone) { ?>
                                <div class="media_phone">
                                    <?php if ($businessViberPhone) { ?>
                                        <a class="mdc-button mdc-button--unelevated viber" href="viber://chat?number=<?= $businessViberPhone->phone; ?>"><img src="/img/viber.png" alt="" > Написать в viber</a>
                                    <?php } ?>
                                    <?php if ($businessWhatsAppPhone) { ?>
                                        <a class="mdc-button mdc-button--unelevated whatsapp" href="whatsapp://send?phone=<?= $businessWhatsAppPhone->phone; ?>"><img src="/img/whatsapp.png" alt="" > Написать в whatsapp</a>
                                    <?php } ?>
                                </div>
                            <?php } ?>


                            <? if (isset($place->email)) { ?>
                                <div class="email">
                                    <?= $place->email ?>
                                </div>
                            <? } ?>
                            <hr class="delimiter" style="margin: 10px 0;">
                            <div style="text-align: center; margin-top: 5px; font-size: 20px;">
                                <?= Yii::t('frontend', 'Share'); ?>
                            </div>
                            <div style="text-align: center; margin-top: 5px;" class="ya-share2" data-services="vkontakte,facebook,gplus,viber,telegram,whatsapp" data-counter></div>
                        </div>
                        <hr class="delimiter">

                        <?php /* проверка на наличие email у ресторана,
                             если его нет, или статус ресторана не "активно" то форму не показываем
                             */ ?>
                        <?php if (($place->email || $place->our_email) && $place->business->status == STATUS_ACTIVE) { ?>
                        <div class="card-content">
                            <?= $this->render('_form', [
                                'model' => $model,
                            ]) ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="card-container col-lg-8">

                    <div class="col-12 visible-lg">
                        <div class="card">
                            <div class="card-content">
                                <div class="navigation" role="navigation">
                                    <a href="<?php echo \yii\helpers\Url::to([
                                        'place/city',
                                        'citySlug' => $place->business->city->slug,
                                        'placeTypeId' => $place->place_type_id
                                    ]) ?>">
                                        <button class="mdc-button" aria-label="Вернуться к списку жилья">
                                            <i class="material-icons mdc-button__icon" aria-hidden="true">arrow_back</i>
                                        </button>
                                        <div class="mdc-typography--subtitle2"><?php echo $place->business->city->name ?>: Смотреть все результаты</div>
                                    </a>
                                </div>
                                <?php require('placeInfo.php'); ?>
                            </div>
                        </div>
                    </div>

                    <?php if(isset($businessPromos) && !empty($businessPromos)) { ?>
                        <div class="col-12 visible">
                            <div class="card">
                                <div class="card-content">
                                    <div class="card-title card-promo-title mdc-typography--headline6"><?= Yii::t('frontend', 'Promotions')?></div>
                                    <?php \drmabuse\slick\SlickWidget::widget([
                                        'container' => '.promo-item',
                                        'settings'  => [
                                            'slick' => [
                                                'adaptiveHeight' => true,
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
                                    <?php foreach ($businessPromos as $businessPromo) { ?>
                                        <div>
                                            <?php if(isset($businessPromo->photos[0]['path'])) { ?>
                                            <div class="card-promo-photo col-md-5">
                                                <img src="<?= Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $businessPromo->photos[0]['path'],
                                                    'w' => 537,
                                                    'h' => 302,
                                                    'fit' => 'crop'
                                                ], true) ?>" alt="<?= $businessPromo->title ?> <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?>">
                                            </div>
                                            <div class="card-promo-description col-md-7">
                                                <div class="card-promo-title col-md-12 card-title mdc-typography--headline6"><?= $businessPromo->title ?></div>
                                                <div class="card-promo-text col-md-12"><?= Yii::$app->formatter->asNtext($businessPromo->text) ?></div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <?php } else { ?>
                                            <div class="card-promo-description-no-photo col-md-12">
                                                <div class="card-promo-title col-md-12 card-title mdc-typography--headline6"><?= $businessPromo->title ?></div>
                                                <div class="card-promo-text col-md-12"><?= Yii::$app->formatter->asNtext($businessPromo->text) ?></div>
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

                    <!-- СЛАЙДЕР -->
                    <div class="col-12">
                        <div class="card">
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
                                <?php } ?>
                                <div class="slick-number">
                                    <?php \frontend\assets\SliderNumbersAssset::register($this);
                                    echo "<span>" . ($currentSlide + 1) . "</span> из " . count($modelBusiness->businessPhotos); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /СЛАЙДЕР -->

                    <!-- УДОБСТВА -->
                    <?php
                    if(Yii::$app->user->can('administrator')) :
                        $amenity = ArrayHelper::map($modelBusiness->amenity, 'id', 'name');
                        if (!empty($amenity)) { ?>
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="amenity">
                                            <?php
                                            foreach ($amenity as $convenience) {
                                                echo '<span>' . $convenience . ' ' . '</span>';
                                            } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php }
                    endif; ?>
                    <!-- /УДОБСТВА -->

                    <!-- ОПИСАНИЕ -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content description">
                                <div class="card-title mdc-typography--headline6"><?php echo Yii::t('common', 'Description') ?></div>
                                <div class="description-text">
                                    <?php echo Yii::$app->formatter->asNtext($place->description); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /ОПИСАНИЕ -->

                    <!-- МЕНЮ -->
                    <?php if(!empty($menus)) { ?>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-content">
                                    <div class="card-title mdc-typography--headline6"><?= Yii::t('common', 'Menus') ?></div>
                                    <ul class="nav nav-tabs">
                                        <?php foreach ($menus as $key => $menu) { ?>
                                            <li <?php if($key == 0) { echo 'class="active"'; } ?>><a href="#<?= $menu->id ?>" data-toggle="tab"><?= $menu->name ?></a></li>
                                        <? } ?>
                                    </ul>
                                    <!-- Tab panes -->
                                    <div class="tab-content" style="height: 300px; overflow-y: auto;">
                                        <?php foreach ($menus as $key => $menu) { ?>
                                            <div class="tab-pane <?php if($key == 0) { echo 'active'; } ?>" id="<?= $menu->id ?>">
                                                <?php foreach ($menu->menuSections as $menuSection) { ?>
                                                    <br><strong><?= $menuSection->name ?></strong> <br>
                                                    <?php foreach ($menuSection->menuItems as $menuItem) { ?>
                                                        <p>
                                                            <?= $menuItem->name ?>
                                                            <br />
                                                            <?php foreach ($menuItem->menuPortions as $menuPortion) { ?>
                                                                <?php if(isset($menuPortion->price)) {
                                                                    echo '<span style="font-size: 12px;">' . $menuPortion->unit . '</span><span class="pull-right" style="padding-right: 5px">' . Yii::$app->formatter->asCurrency($menuPortion->price, null, [\NumberFormatter::MIN_FRACTION_DIGITS => 0, \NumberFormatter::MAX_FRACTION_DIGITS => 2]) . '</span>';
                                                                } else {
                                                                    echo '<span style="font-size: 12px;">' . $menuPortion->unit . '</span>';
                                                                } ?>
                                                            <?php } ?>
                                                        </p>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    
                    <!-- ФАЙЛЫ МЕНЮ -->
                    <?php if ($place->placeMenuFiles) { ?>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-content">
                                    <div class="card-title mdc-typography--headline6"><?= Yii::t('common', 'Menu') ?></div>
                                    <ul class="list-unstyled">
                                        <?php foreach ($place->placeMenuFiles as $doc) { ?>
                                            <li>
                                                <a target="_blank" href="<?= $doc->base_url . '/' . $doc->path ?>"><?= $doc->name ?></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- / -->
                    
                </div>
            </div>

            <!-- КАРТА -->
            <div class="row">
                <div class="col-md-12 map">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-title mdc-typography--headline6"><?php echo 'Карта' ?></div>
                            <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ОТЗЫВЫ -->
            <div class="row">
                <div class="col-md-12 map">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-title mdc-typography--headline6"><?php echo 'Отзывы' ?></div>

                            <div id="disqus_thread"></div>
                            <script>

                                /**
                                 *  RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
                                 *  LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables*/

                                var disqus_config = function () {
                                this.page.url = '<?php echo Url::canonical(); ?>';  // Replace PAGE_URL with your page's canonical URL variable
                                this.page.identifier = '<?php echo Url::canonical(); ?>' // Replace PAGE_IDENTIFIER with your page's unique identifier variable
                                };

                                (function() { // DON'T EDIT BELOW THIS LINE
                                    var d = document, s = d.createElement('script');
                                    s.src = 'https://weekend-by.disqus.com/embed.js';
                                    s.setAttribute('data-timestamp', +new Date());
                                    (d.head || d.body).appendChild(s);
                                })();
                            </script>
                            <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- всплывающее окно для времени работ ресторана -->
<div class="modal fade" id="opening_hours__modal" tabindex="-1" role="dialog" aria-labelledby="opening_hours__modal" style="top: 250px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 2px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="opening_hours__modal">Время работы</h4>
            </div>
            <div class="modal-body" style="line-height: 1.6; font-size: 16px; text-align: center;">
                <?php
                
                    // Генерирует время работы или выходной
                    $getDayName = function ($day, $from, $to) use ($openingHoursDaysOff) {
                        if ($from === '00:00' && $to === '00:00' && !$openingHoursDaysOff[$day]) {
                            return 'Круглосуточно';
                        }
                        
                        return ($openingHoursDaysOff[$day] == 1) ? 'Выходной' : $from . '–' . $to;
                    };
                
                ?>
                <?php foreach ($openingHoursData as $day => $hours) { ?>
                    <?php if (date('l') === $day) { ?>
                        <span style="background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAoAAAAHCAYAAAAxrNxjAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAGlJREFUeNpi/P//PwMuwMjIKA2k1gHxFwaQQmwYCECK7gExiHMMJDABiJcCMQ+SIjkkRVeBWIIBSeAwSDEWRaIw56kD8XMkxQ+h7PMwRWCFUNUgxU+gCjAUwRVCFatArdoLxELongMIMAANx1tBwGkjIgAAAABJRU5ErkJggg==) no-repeat left center;
                                     padding-left: 20px;
                                     margin-left: -20px;"><?php echo $russianDayNames[$day] . ' ' . $getDayName($day, $hours[0], $hours[1]); ?></span>
                    <?php } else { ?>
                        <span><?php echo $russianDayNames[$day] . ' ' . $getDayName($day, $hours[0], $hours[1]); ?></span>
                    <?php } ?>
                    <br>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!-- / -->

<!-- Всплывающее окно для заказа столика -->
<div class="modal fade" id="reservation-modal" tabindex="-1" role="dialog" aria-labelledby="reservation-modal">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 2px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="reservation-modal">Заказать столик</h4>
            </div>
            <div class="modal-body">
                
                <!-- (2) Вторая часть формы бронирования -->
                <div class="ReservationForm">
                    <?php $form = ActiveForm::begin([
                        'options' => ['class' => 'smsSendForm'],
                    ]); ?>

                    <?= $form->field($model, 'user_name')->label('Имя'); ?>
                    <?= $form->field($model, 'user_phone')->textInput(['type' => 'tel'])->label('Телефон'); ?>

                    <!-- Поле ввода SMS-кода -->
                    <div id="smsCodeContainer" class="form-group" style="display: none;">
                        <label class="control-label">Код подтверждения</label>
                        <input id="smsFormCode" type="text" class="form-control" autocomplete="off">

                        <div class="help-block"></div>
                    </div>
                    <!-- / -->

                    <div class="form-group" style="text-align: center">
                        <?= Html::submitButton('Заказать столик', ['class' => 'btn btn-success smsSendButton']); ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
                <!-- / -->
                
                <!-- События сообщений -->
                <div class="result-reservation"
                     style="font-weight: bold;
                            text-align: center;
                            color: #3c763d;
                            display: none;">Ваша заявка принята. Администратор свяжется с Вами в течении 5 минут.</div>

                <div class="error-reservation"
                     style="font-weight: bold;
                            text-align: center;
                            color: #a94442;
                            display: none;">Сервис SMS-рассылки временно недоступен. Попробуйте повторить заказ через минуту.</div>

                <div class="server-error-reservation"
                     style="font-weight: bold;
                            text-align: center;
                            color: #a94442;
                            display: none;">При обработке формы произошла внутрення ошибка сервера.</div>

                <div class="wait-reservation"
                     style="font-weight: bold;
                            text-align: center;
                            display: none;">В течение 30 секунд на указанный номер телефона придёт код подтверждения.</div>
                <!-- / -->
            </div>
        </div>
    </div>
</div>
<!-- / -->

<?php if ($place->promo_status) { ?>
<!-- Всплывающее окно для получения скидки -->
<div class="modal fade" id="discount--modal" tabindex="-1" role="dialog" aria-labelledby="discount--modal" style="top: 250px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 2px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="discount--modal">Получить скидку 10%</h4>
            </div>
            <div class="modal-body">
                
                <form id="discount--form" action="/sms/discount" method="post">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->getRequest()->getCsrfToken() ?>">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label" for="discount--phone">Введите номер телефона</label>
                    </div>
                    <div class="input-group">
                        <input id="discount--phone" name="phone" value="+375" data-place_id="<?= $place->id ?>" class="form-control">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-default" style="line-height: 20px; padding: 6px 12px;">Получить SMS</button>
                        </span>
                    </div>
                    <div style="margin-top: 5px">
                        <p>
                            Покажите это СМС-сообщение официанту.
                        </p>
                    </div>
                </form>
                
                <div class="discount--error"
                     style="margin-top: 5px;
                            font-weight: bold;
                            color: #a94442;
                            display: none;"></div>
                
            </div>
        </div>
    </div>
</div>
<!-- / -->
<?php } ?>
