<?php
/* @var $this yii\web\View */

$this->registerAssetBundle('frontend\assets\SlickAsset');
$this->registerJsFile("//api-maps.yandex.ru/2.1/?lang=ru_RU&coordorder=longlat", ['type' => 'text/javascript']);
$this->registerJs('
		var myMap,
			myPlacemark;

		// Дождёмся загрузки API и готовности DOM.
		ymaps.ready(init);

		function init () {
			// Создание экземпляра карты и его привязка к контейнеру с
			// заданным id ("map").
			myMap = new ymaps.Map("map", {
				// При инициализации карты обязательно нужно указать
				// её центр и коэффициент масштабирования.
				center: [' . $place->lat . ', ' . $place->lng . '], // Москва
				zoom: 13
			}, {
				searchControlProvider: "yandex#search"
			});
			
			myPlacemark = new ymaps.Placemark([' . $place->lat . ', ' . $place->lng . '], {
				content: "234",
				balloonContent: ""
				});			

			myMap.geoObjects.add(myPlacemark);
			
			document.getElementById("destroyButton").onclick = function () {
				// Для уничтожения используется метод destroy.
				myMap.destroy();
			};

		}
	', 3);
?>
<div class="content">

    <div class="body-content">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-lg-offset-0 thumbnail-container">
                <div class="thumbnail">
                    <div class="row">

                        <div class="col-sm-12 col-md-12 col-lg-12 info-container">
                            <div class="row">
                                <div class="col-sm-5 col-md-5 col-lg-5 cover-container">
                                    <?php if (isset($place->placePhotos[0]->path)) { ?>
                                    <img class="cover-image" src="<?= Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => $place->placePhotos[0]->path,
                                        'w' => 416,
                                        'h' => 234,
                                        'fit' => 'crop'
                                    ], true) ?>" alt="...">
                                    <?php } else { ?>
                                        <span>Изображение отсутствует</span>
                                    <?php } ?>
                                </div>
                                <div class="col-sm-7 col-md-7 col-lg-7 info-box tac">
                                    <h1 class="place-name">
                                        <div><?= $place->name ?></div>
                                    </h1>
                                    <div class="property-subtitles">
                                        <div class="place-district">Центральный район<?php // $model->district ?></div>
                                    </div>
                                    <div>
                                        <button class="btn">Забронировать</button>
                                    </div>
                                </div>
                                <div class="page-menu tac">
                                    <div class="col-xs-4">Обзор</div>
                                    <div class="col-xs-4">Меню</div>
                                    <div class="col-xs-4">Фотографии</div>
                                </div>
                                <div class="col-sm-7 col-md-7 col-lg-7">
                                    <div>
                                        <h2>Номер телефона</h2>
                                        <span>+375 29 765-43-21</span>
                                    </div>
                                    <div>
                                        <h2>Кухня</h2>
                                        <span>Итальянская</span>
                                    </div>
                                    <div>
                                        <h2>Средний чек</h2>
                                        <span><?= Yii::$app->formatter->asCurrency(40) ?> за двоих</span>
                                    </div>
                                    <div>
                                        <h2>Часы работы</h2>
                                        <span>Сегодня с 16:00 до 22:00</span>
                                        <br>
                                        <span class="place-caption">Подробнее</span>
                                    </div>
                                    <div>
                                        <h2>Адрес</h2>
                                        <span><?= $place->address ?></span>
                                    </div>
                                    <div class="place-map">
                                        <img src="http://placehold.it/345x120?text=Карта" >
                                    </div>
                                    <div>
                                        <h2>О заведении</h2>
                                        <span>Ресторан «Fornello», расположенный на первом этаже Minsk Marriott Hotel (Минск Марриотт Отель), представляет собой светлое пространство, стилизованное под классическую итальянскую тратторию с уютной обстановкой, традиционной деревянной мебелью и открытой кухней с уникальным шефским столом. Ранним утром в ресторане можно отведать сытный завтрак («шведский стол») из блюд на основе натуральных ингредиентов, днем сервировка меняется на обеденную, вечером создаются прекрасные условия и атмосфера для ужинов. Перед посетителями заведения через панорамные окна открывается прекрасный умиротворяющий вид на внутренний дворик с фонтанами и реку Свислочь.</span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div>
                                        <h2>Меню</h2>
                                        <span><?= $place->address ?></span>
                                    </div>
                                    <div>
                                        <h2>Фотографии</h2>
                                        <span>Фотографии</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- КАРУСЕЛЬ -->
                        <?php /* if (!empty($place->placePhotos)): ?>
                            <div class="col-sm-12 col-md-12 col-lg-12 images">
                                <div id="carousel-example-generic" class="carousel slide" data-ride="carousel" data-interval="">

                                    <!-- Indicators -->
                                    <ol class="carousel-indicators">
                                        <?
                                        $i=0;
                                        foreach ($place->placePhotos as $photo) {
                                            ?>
                                            <li data-target="#carousel-example-generic" data-slide-to="<?= $i ?>"<? if(!$i) {echo " class='active'";}?>></li>
                                            <?
                                            $i++;
                                        }
                                        ?>
                                    </ol>

                                    <!-- Wrapper for slides -->
                                    <div class="carousel-inner" role="listbox">
                                        <?
                                        $i=0;
                                        foreach ($place->placePhotos as $photo) {
                                            ?>
                                            <div class="item<? if(!$i) {echo ' active';}?>">
                                                <!--img class="carousel-image" src="<?//= '/img/' . $homestead->id . '/' . $image->filename ?>" alt="..."-->
                                                <div class="carousel-image" style=
                                                "background: url('<?=
                                                Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $photo->path,
                                                    'w' => 800
                                                ], true)
                                                ?>') no-repeat center;
                                                    background-size: cover;"
                                                ></div>
                                            </div>
                                            <?
                                            $i++;
                                        }
                                        ?>
                                    </div>

                                    <!-- Controls -->
                                    <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
                                        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
                                        <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>

                                </div>
                            </div>
                        <?php endif; */ ?>
                        <!-- /КАРУСЕЛЬ -->

                        <!-- СЛАЙДЕР -->
                        <?php \drmabuse\slick\SlickWidget::widget([
                            'container' => '.single-item',
                            'settings'  => [
                                'slick' => [
                                    'dots' => true,
                                    'infinite' =>  true,
                                    'slidesToShow' => 1,
                                    'centerMode' => true,
                                    'centerPadding' => 600,
                                    'variableWidth' => true,
                                    // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                                    // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                                    /* 'responsive' => [
                                        [
                                            'breakpoint'=> 768,
                                            'settings'=> [
                                                'arrows'=> false,
                                                'centerMode'=> true,
                                                'centerPadding'=> 40,
                                                'slidesToShow'=> 3
                                            ]
                                        ]
                                    ], */
                                ],
                                // 'slickGoTo' => 3,
                            ]
                        ]) ?>

                        <div class="slider single-item col-md-12">
                            <?php foreach ($place->placePhotos as $photo) { ?>
                                <div>
                                    <img src="<?php echo Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => $photo->path,
                                        // 'w' => 800
                                    ], true) ?>">
                                </div>
                            <?php } ?>
                        </div>
                        <!-- /СЛАЙДЕР -->

                        <!-- КАРТА -->
                        <!--div class="col-sm-12 col-md-12 col-lg-12 map">
                            <div id='qwe'>
                                <div id='asd'>
                                    <div id="map"></div>
                                </div>
                            </div>
                            <br>
                            <br>
                        </div-->

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>