<?php
/* @var $this \yii\web\View */

use common\models\BusinessPhone;
use drmabuse\slick\SlickWidget;
use frontend\assets\EkkoLightBoxAsset;
use frontend\assets\FrontendAsset;
use frontend\assets\PropertyAsset;
use yii\helpers\Url;

PropertyAsset::register($this);
$this->registerJsFile(appendTimestamp('js/phone_click.js'), ['depends' => [FrontendAsset::className()]]);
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
                center: [' . $this->params['latitude'] . ', ' . $this->params['longitude'] . '],
                zoom: 13,

            }, {
                searchControlProvider: "yandex#search"
            });

            myPlacemark = new ymaps.Placemark([' . $this->params['latitude'] . ', ' . $this->params['longitude'] . '], {

                balloonContent: ""
            });

            myMap.geoObjects.add(myPlacemark);
        }
    }
');
EkkoLightBoxAsset::register($this);

$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

$description = (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) ?
    trim($seotoolsMetaData['description']) :
    $this->params['defaultDescription'];

Yii::$app->seotools->setMeta([
    'description' => $description,
]);

/* @var $content string */

$this->beginContent('@frontend/views/layouts/base.php') ?>
    <?php if (isset($this->params['cover-image-path'])) { ?>
        <?php $coverImageURL = Yii::$app->glide->createSignedUrl([
            'glide/index',
            'path' => $this->params['cover-image-path'],
            'w' => 1920,
            'h' => 1190,
            'fit' => 'crop'], true) ?>
        <div class="cover-image <?//= $blurClass ?>" style="background-image: url('<?php echo $coverImageURL ?>')"></div>
    <?php } ?>

    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-1-desktop"></div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-10-desktop mdc-layout-grid__cell--span-5-tablet">
                <div class="mdc-layout-grid__inner">
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8-desktop">
                        <div class="mdc-layout-grid__inner">

                            <!-- HEADER CARD -->
                            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                                <div class="header-card mdc-card mdc-card--outlined">
                                    <div class="header-card__primary">
                                        <!-- Navigation -->
                                        <div class="navigation" role="navigation">
                                            <a href="<?php echo Url::to([
                                                Yii::$app->controller->id . '/city',
                                                'citySlug' => $this->params['city-slug']
                                            ]) ?>">
                                                <button class="mdc-button" aria-label="Вернуться к списку объявлений">
                                                    <i class="material-icons mdc-button__icon" aria-hidden="true">arrow_back</i>
                                                </button>
                                                <div class="mdc-typography--subtitle2"><?php echo $this->params['city-name'] ?>: Смотреть все результаты</div>
                                            </a>
                                        </div>

                                        <!-- Header -->
                                        <h1 class="header-card__title mdc-typography mdc-typography--headline5">
                                            <?php echo isset($this->blocks['header']) ? $this->blocks['header'] : '' ?>
                                        </h1>
                                        <div class="header-card__subtitle mdc-typography mdc-typography--body2">
                                            <?php echo isset($this->params['location']) ? $this->params['location'] : '' ?>
                                            <?php if (isset($this->params['subway-station']) && !empty($this->params['subway-station'])) { ?>
                                                <div class="header-card__subway-stations">
                                                    <img class="header-card__subway-stations--icon"
                                                         src="/img/Moscow-metro-logo.svg"
                                                         alt="Логотип метрополитена"
                                                         title="метро">
                                                    <?php echo $this->params['subway-station'] ?>
                                                </div>
                                            <? } ?>
                                        </div>
                                    </div>

                                    <div class="header-card__secondary">
                                        <table>
                                            <tbody class="mdc-typography mdc-typography--headline5">
                                                <tr class="mdc-layout-grid__inner">
                                                    <?php if(isset($this->params['guests'])) { ?>
                                                        <td class="mdc-layout-grid__cell--span-3-desktop">
                                                            <div class="mdc-typography mdc-typography--caption">Спальных мест</div>
                                                            <div><?= $this->params['guests'] ?></div>
                                                        </td>
                                                    <? } ?>
                                                    <td class="mdc-layout-grid__cell--span-3-desktop">
                                                        <div class="mdc-typography mdc-typography--caption">Комнат</div>
                                                        <div><?= ($this->params['rooms'] == 100) ? 'Студия' : $this->params['rooms'] ?></div>
                                                    </td>

                                                    <?php if (isset($this->params['room-area'])) { ?>
                                                        <td class="mdc-layout-grid__cell--span-3-desktop">
                                                            <div class="mdc-typography mdc-typography--caption">Общая площадь</div>
                                                            <div><?= $this->params['room-area'] ?> м<sup>2</sup></div>
                                                        </td>
                                                    <?php } ?>

                                                    <?php if (isset($this->params['floor']) && isset($this->params['floors-number'])) { ?>
                                                        <td class="mdc-layout-grid__cell--span-3-desktop">
                                                            <div class="mdc-typography mdc-typography--caption">Этаж</div>
                                                            <div><?php echo $this->params['floor'] ?>/<?php echo $this->params['floors-number'] ?></div>
                                                        </td>
                                                    <?php } ?>

                                                    <?php if (isset($this->params['advance-payment-period'])) { ?>
                                                        <td class="mdc-layout-grid__cell--span-3-desktop">
                                                            <div class="mdc-typography mdc-typography--caption">Предоплата</div>
                                                            <div><?= $this->params['advance-payment-period'] ?> мес.</div>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="header-card__seller visible-xs">
                                        <ul class="mdc-list mdc-list--two-line mdc-list--avatar-list mdc-list--non-interactive" style="padding: 0">
                                            <li class="mdc-list-item mdc-ripple-upgraded">
                                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">
                                                    <?php if(isset($this->params['avatar'])) { ?>
                                                        <img src="<?= $this->params['avatar'] ?>" alt="avatar" width="40px" height="40px" style="border-radius: 20px;">
                                                    <? } else { ?>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40">
                                                            <g fill="none" fill-rule="evenodd">
                                                                <path d="M20 0C8.96 0 0 8.96 0 20s8.96 20 20 20 20-8.96 20-20S31.04 0 20 0z" fill="#9e9e9e" fill-rule="nonzero"></path>
                                                                <path d="M20 17.727c2.767 0 5-2.233 5-5s-2.233-5-5-5-5 2.233-5 5 2.233 5 5 5zm0 2.954c-6.11 0-10.908 2.954-10.908 5.681A13.018 13.018 0 0 0 20 32.271c4.552 0 8.598-2.354 10.908-5.909 0-2.727-4.798-5.68-10.908-5.68z" fill="#ececec" fill-rule="nonzero"></path>
                                                                <path d="M0 0h40v40H0z"></path>
                                                            </g>
                                                        </svg>
                                                    <? } ?>
                                                </span>
                                                <span class="mdc-list-item__text">
                                                    <span class="mdc-list-item__primary-text"><?php echo $this->params['seller-name'] ?></span>
                                                    <span class="mdc-list-item__secondary-text">На Weekend.by с <?= $this->params['client-year'] ?> г.</span>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                            <!-- PHOTOS CARD -->
                            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                                <div class="photos-card mdc-card mdc-card--outlined">
                                    <!-- СЛАЙДЕР -->
                                    <div class="col-12">
                                        <div class="photoNumber">
                                            <?php if(!empty($this->params['video']->link)) {
                                                $currentSlide = 0;
                                            } else {
                                                if(count($this->params['photos']) > 1) {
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

                                            <?php if (count($this->params['photos']) > 0) { ?>
                                                <div class="slider single-item">
                                                    <?php if(!empty($this->params['video']->link)) { ?>
                                                        <div>
                                                            <?= \lesha724\youtubewidget\Youtube::widget([
                                                                'video'=>$this->params['video']->link,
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

                                                    <?php
                                                        if (\Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) {
                                                            $paramsForGlide = [
                                                                'glide/index',
                                                                'fit' => 'crop',
                                                                'h' => 350,
                                                                'w' => 350,
                                                            ];
                                                        } else {
                                                            $paramsForGlide = [
                                                                'glide/index',
                                                                'h' => 400,
                                                            ];
                                                        }
                                                    ?>
                                                    <?php foreach ($this->params['photos'] as $photo) { ?>
                                                        <?php $paramsForGlide['path'] = $photo['path'] ?>
                                                        <div>
                                                            <a href="<?= Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $photo['path'],
                                                                'fit' => 'crop'
                                                            ], true) ?>" data-gallery="photo-gallery" data-toggle="lightboxGallery">
                                                                <img src="<?php echo Yii::$app->glide->createSignedUrl(
                                                                    $paramsForGlide
                                                                , true) ?>">
                                                            </a>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="slick-number">
                                                    <?php \frontend\assets\SliderNumbersAssset::register($this);
                                                    echo "<span>" . ($currentSlide + 1) . "</span> из " . count($this->params['photos']); ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <!-- /СЛАЙДЕР -->
                                </div>
                            </div>

                            <!-- DESCRIPTION CARD -->
                            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                                <div class="description-card mdc-card mdc-card--outlined">
                                    <div class="description-card__primary">
                                        <h2 class="description-card__title mdc-typography mdc-typography--headline6">Описание</h2>
                                    </div>
                                    <div class="description-card__secondary mdc-typography mdc-typography--body2">
                                        <?php echo $this->params['description'] ?>
                                    </div>
                                </div>
                            </div>

                            <!-- ДРУГИЕ ОБЪЯВЛЕНИЯ ПРОДАВЦА -->
                            <?php if(isset($this->params['another_property_counter'])) { ?>
                                <?php if(count($this->params['another_property_client']) > 0) { ?>
                                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                                        <div class="description-card mdc-card mdc-card--outlined">
                                            <div class="card-content other-flat-block">
                                                <h2 class="description-card__title mdc-typography mdc-typography--headline6" style="padding-bottom: 1rem">Другие объявления продавца</h2>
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
                                                            'arrows'=> false,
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

                                                <div class="slider promo-item other-flat-slider">
                                                    <?php foreach ($this->params['another_property_client'] as $otherProperty) { ?>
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
                        </div>
                    </div>

                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4-desktop">
                        <div class="info-card mdc-card mdc-card--outlined">
                            <div class="price-and-action-wrapper">
                                <div class="info-card__price">
                                    <div class="info-card__price-main mdc-typography mdc-typography--headline5">
                                        <?php if(!empty($this->params['from_price'])) { echo 'От'; } ?>
                                         <?php echo $this->params['price'] ?>
                                        <span class="info-card__price-main-description mdc-typography mdc-typography--caption">
                                            <?php echo $this->params['price-description'] ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="info-card__actions mdc-card__actions">
                                    <div class="info-card__action-buttons mdc-card__action-buttons">
                                        <button class="info-card__action--button mdc-button mdc-button--unelevated mdc-card__action mdc-card__action--button show_phones"
                                                data-toggle="modal"
                                                data-target="#phoneModal"
                                                data-id="<?= $this->params['business_id'] ;?>"
                                                onclick="<?= $this->params['gtag'] ?>; <?= $this->params['ym'] ?>;">
                                            <div class="mdc-button__ripple"></div>
                                            <span class="mdc-button__label">Показать&nbspтелефон</span>
                                            <div>8 029 XXX-XX-XX</div>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="info-card__seller-info hidden-xs">
                                <ul class="mdc-list mdc-list--two-line mdc-list--avatar-list mdc-list--non-interactive" style="padding: 0">
                                    <li class="mdc-list-item mdc-ripple-upgraded">
                                        <span class="mdc-list-item__graphic material-icons" aria-hidden="true">
                                            <?php if(isset($this->params['avatar'])) { ?>
                                                <img src="<?= $this->params['avatar'] ?>" alt="avatar" width="40px" height="40px" style="border-radius: 20px;">
                                            <? } else { ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40">
                                                    <g fill="none" fill-rule="evenodd">
                                                        <path d="M20 0C8.96 0 0 8.96 0 20s8.96 20 20 20 20-8.96 20-20S31.04 0 20 0z" fill="#9e9e9e" fill-rule="nonzero"></path>
                                                        <path d="M20 17.727c2.767 0 5-2.233 5-5s-2.233-5-5-5-5 2.233-5 5 2.233 5 5 5zm0 2.954c-6.11 0-10.908 2.954-10.908 5.681A13.018 13.018 0 0 0 20 32.271c4.552 0 8.598-2.354 10.908-5.909 0-2.727-4.798-5.68-10.908-5.68z" fill="#ececec" fill-rule="nonzero"></path>
                                                        <path d="M0 0h40v40H0z"></path>
                                                    </g>
                                                </svg>
                                            <? } ?>
                                        </span>
                                        <span class="mdc-list-item__text">
                                            <span class="mdc-list-item__primary-text"><?php echo $this->params['seller-name'] ?></span>
                                            <span class="mdc-list-item__secondary-text">На Weekend.by с <?= $this->params['client-year'] ?> г.</span>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="shared-block"><?= Yii::t('frontend', 'Share'); ?></div>
                            <div class="ya-share2" data-services="vkontakte,facebook,gplus,viber,telegram,whatsapp" data-counter></div>
                        </div>
                    </div>

                    <!-- КАРТА -->
                    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
                        <div class="map-card mdc-card mdc-card--outlined">
                            <div class="map-card__primary">
                                <h2 class="map-card__title mdc-typography mdc-typography--headline6">Карта</h2>

                                <div class="map-card__content">
                                    <div class="map-card__content-map" id="yandex-map"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-1-desktop"></div>
        </div>

        <div class="modal fade bd-example-modal-sm" tabindex="-1" id="phoneModal" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content" style="padding: 24px">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <?php foreach ($this->params['phones'] as $phone) {
                        if (isset($phone[BusinessPhone::PHONE])) { ?>
                            <a href="tel:<?= $phone[BusinessPhone::PHONE] ?>">
                                <h3><?= $phone[BusinessPhone::PHONE] ?></h3>
                            </a>
                        <?php } ?>
                        <?php if (isset($phone[BusinessPhone::VIBER]) || isset($phone[BusinessPhone::WHATSAPP])) { ?>
                            <div class="media_phone">
                                <?php if (isset($phone[BusinessPhone::VIBER])) { ?>
                                    <a class="mdc-button mdc-button--unelevated viber"
                                       href="viber://chat?number=<?= $phone[BusinessPhone::VIBER]; ?>">
                                        <img src="/img/viber.png" alt="">
                                        Написать в viber
                                    </a>
                                <?php }
                                if (isset($phone[BusinessPhone::WHATSAPP])) { ?>
                                    <a class="mdc-button mdc-button--unelevated whatsapp"
                                       href="https://api.whatsapp.com/send?phone=<?= substr($phone[BusinessPhone::WHATSAPP], 1); ?>">
                                        <img src="/img/whatsapp.png" alt="">
                                        Написать в whatsapp
                                    </a>
                                <?php } ?>
                            </div>
                        <?php }
                    } ?>
                    <?php if (isset($this->params['e-mail']) && !empty($this->params['e-mail'])) {
                        ?>
                        <div class="email">
                            <?= $this->params['e-mail']; ?>
                        </div>
                    <?php } ?>
                    <label>Пожалуйста, скажите, что узнали номер на WEEKEND.BY</label>
                </div>
            </div>
        </div>

        <?php echo $content ?>

    </div>
<?php $this->endContent() ?>