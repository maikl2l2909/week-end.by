<?php
/* @var $this yii\web\View */
/* @var $city common\models\City */
/* @var $properties common\models\Property */
/* @var $places common\models\Place;  */
/* @var $stomatology common\models\stomatology */
/* @var $hotels common\models\Hotel[] */

use common\models\Business;
use common\models\PlaceType;
use drmabuse\slick\SlickWidget;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $city->name;
//$this->params['breadcrumbs'][] = $this->title;
//$city->photos[0]['path']
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('/css/city-index.css'), [
    'depends' => FrontendAsset::class
]);
//\frontend\assets\LazyLoadAsset::register($this);
?>
<div class="mdc-layout-grid">
    <div class="row">
        <div class="col-md-12">
            <div class="thumbnail">
                <?php if (isset($city->photos[0]['path'])) { ?>
                    <div class="block-header" style="background: url(<?= Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $city->photos[0]['path'],
                    'w' => 1920,
                    // 'h' => 350,
                    'fit' => 'crop'
                ], true) ?>) no-repeat center; background-size: cover;">
                        <div class="h1-heading-wrapper">
                            <h1 class="mdc-typography mdc-typography--headline4"><?= Yii::t('frontend', 'Recreation and entertainment in') . ' ' . $city->prepositional; ?></h1>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="block-header">
                        <!--Место для заглушки (если нужна будет)-->
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php /*БЛОК КВАРТИРЫ НА СУТКИ */?>
    <?php if (!empty($properties)) { ?>
        <div class="row">
            <?php SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
            <div class="col-md-12">
                <div class="thumbnail">
                    <div class="box-business">
                        <a href="<?= Url::toRoute(['property/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                            <div class="box-business-heading">
                                <div class="box-business-heading-title">
                                    <h2 class="business-name mdc-typography mdc-typography--headline5"><?= Yii::t('frontend', 'Vacation rentals')?></h2>
                                </div>
                                <div class="box-business-heading-button">
                                    <span class="mdc-button mdc-ripple-upgraded">Смотреть все</span>
                                </div>
                            </div>
                        </a>
                        <div class="clearfix"></div>
                        <?php foreach ($properties as $property) { ?>
                            <div class="listing col-xs-6 col-md-4 col-lg-3">
                                <?php if(!empty($property->business->videos)) :?>
                                    <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                <?php endif; ?>
                                <div class="thumbnail">
                                    <div class="favorites add-to-favorites" data-business_id="<?= $property->business->id ?>">
                                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                                    </div>
                                    <? $modelBusiness = $property->business; ?>
                                    <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                                        <div class="images">
                                            <div class="slider">
                                                <?php foreach ($property->business->businessPhotos as $key => $photo) { ?>
                                                    <div>
                                                        <?php
                                                        $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $property->business->businessPhotos[$key]['path'],
                                                                'w' => 537,
                                                                'h' => 302,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) . "'>";
                                                        ?>
                                                        <?= Html::a($slidePhoto,
                                                            ['property/listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                                            ['class' => 'count_clicks', 'target' => "_blank"]); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <span>Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?></span>
                                    <?php } ?>
                                    <div class="caption" style="position: relative">
                                        <?= Html::a('',
                                            ['property/listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                        <div class="h2 address"><?= $property->address ?><span class="paragraph-end"></span></div>
                                        <div class="rooms">
                                            <?php echo 'Комнат: ' . (($property->rooms == 100) ? 'Студия' : $property->rooms) . ' · Спальных мест: ' . $property->guests ?>
                                        </div>
                                        <span class="price"><?= $property->price && $exchangeRate ?
                                                Yii::$app->formatter->asCurrency($property->price / $exchangeRate) :
                                                Yii::$app->formatter->asCurrency($property->price)
                                            ?></span>
                                    </div>
                                    <div class="card-footer" style="position: relative">
                                        <?= Html::a('',
                                            ['property/listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php /*БЛОК КВАРТИРЫ НА ДЛИТЕЛЬНЫЙ СРОК */?>
    <?php if (!empty($longTermRentals)) { ?>
        <div class="row">
            <?php SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
            <div class="col-md-12">
                <div class="thumbnail">
                    <div class="box-business">
                        <a href="<?= Url::toRoute(['long-term-rental/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                            <div class="box-business-heading">
                                <div class="box-business-heading-title">
                                    <h2 class="business-name mdc-typography mdc-typography--headline5">Квартиры на длительный срок</h2>
                                </div>
                                <div class="box-business-heading-button">
                                    <span class="mdc-button mdc-ripple-upgraded">Смотреть все</span>
                                </div>
                            </div>
                        </a>
                        <div class="clearfix"></div>
                        <?php foreach ($longTermRentals as $longTermRental) { ?>
                            <div class="listing col-xs-6 col-md-4 col-lg-3">
                                <?php if(!empty($longTermRental->business->videos)) :?>
                                    <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                <?php endif; ?>
                                <div class="thumbnail">
                                    <div class="favorites add-to-favorites" data-business_id="<?= $longTermRental->business->id ?>">
                                        <i class="material-icons <?= in_array($longTermRental->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                                        <i class="material-icons <?= in_array($longTermRental->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                                    </div>
                                    <? $modelBusiness = $longTermRental->business; ?>
                                    <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                                        <div class="images">
                                            <div class="slider">
                                                <?php foreach ($longTermRental->business->businessPhotos as $key => $photo) { ?>
                                                    <div>
                                                        <?php
                                                        $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $longTermRental->business->businessPhotos[$key]['path'],
                                                                'w' => 537,
                                                                'h' => 302,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) . "'>";
                                                        ?>
                                                        <?= Html::a($slidePhoto,
                                                            ['long-term-rental/view', 'slug' => $longTermRental->slug, 'citySlug' => $longTermRental->business->city->slug],
                                                            ['class' => 'count_clicks', 'target' => "_blank"]); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <span>Квартира на длительный срок &mdash; <?= htmlspecialchars($longTermRental->address, ENT_QUOTES) ?>, <?= htmlspecialchars($longTermRental->business->city->name, ENT_QUOTES) ?></span>
                                    <?php } ?>
                                    <div class="caption" style="position: relative">
                                        <?= Html::a('',
                                            ['long-term-rental/view', 'slug' => $longTermRental->slug, 'citySlug' => $longTermRental->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                        <div class="h2 address"><?= $longTermRental->address ?><span class="paragraph-end"></span></div>
                                        <div class="rooms">
                                            <?php echo 'Комнат: ' . $longTermRental->rooms ?>
                                        </div>
                                        <span class="price"><?= $longTermRental->price && $exchangeRate ?
                                                Yii::$app->formatter->asCurrency($longTermRental->price / $exchangeRate) :
                                                Yii::$app->formatter->asCurrency($longTermRental->price)
                                            ?></span>
                                    </div>
                                    <div class="card-footer" style="position: relative">
                                        <?= Html::a('',
                                            ['long-term-rental/view', 'slug' => $longTermRental->slug, 'citySlug' => $longTermRental->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php /*БЛОК КАФЕ */?>
    <?php if (!empty($cafes)) { ?>
        <div class="row">
            <div class="col-md-12">
                <div class="thumbnail">
                    <div class="box-business">
                        <a href="<?= Url::toRoute(['place/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                            <div class="box-business-heading">
                                <div class="box-business-heading-title">
                                    <h2 class="business-name mdc-typography mdc-typography--headline5"><?= Yii::t('frontend', 'Cafes')?></h2>
                                </div>
                                <div class="box-business-heading-button">
                                    <span class="mdc-button mdc-ripple-upgraded">Смотреть все</span>
                                </div>
                            </div>
                        </a>
                        <div class="clearfix"></div>
                        <?php foreach ($cafes as $place) {
                            $place->checkOpeningHours = $place->checkOpeningHours(); ?>
                            <div class="listing col-xs-6 col-md-4 col-lg-3">
                                <div class="thumbnail">
                                    <?php if(!empty($place->business->videos)) :?>
                                        <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                    <?php endif; ?>
                                    <div class="favorites add-to-favorites" data-business_id="<?= $place->business->id ?>">
                                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                                    </div>
                                    <? $modelBusiness = $place->business; ?>
                                    <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                                        <div class="images">
                                            <div class="slider">
                                                <?php foreach ($place->business->businessPhotos as $key => $photo) { ?>
                                                    <div>
                                                        <?php
                                                        $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $place->business->businessPhotos[$key]['path'],
                                                                'w' => 537,
                                                                'h' => 302,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) . "'>";
                                                        ?>

                                                        <?= Html::a($slidePhoto,
                                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                                            ['class' => 'count_clicks', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <span>Ресторан &mdash; <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?></span>
                                    <?php } ?>
                                    <div class="caption" style="position: relative">
                                        <?= Html::a('',
                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                            ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                        <div class="h2"><?= $place->name ?><span class="paragraph-end"></span></div>
                                        <div class="h3"><?= $place->address ?></div>
                                        <div class="time">
                                            <span class="glyphicon glyphicon-time" aria-hidden="true" style="color: rgb(51,51,51); position: relative; top: 2px;"></span>
                                            <?= ' ' . $place->checkOpeningHours; ?>
                                        </div>
                                        <?/*<div class="rooms">
                                        <?php
                                            echo 'Комнат: ' . $place->rooms . ' · Спальных мест: ' . $place->guests;
                                        ?>
                                    </div>
                                    <span class="price"><?= Yii::$app->formatter->asCurrency($place->price) ?></span>*/?>
                                    </div>
                                    <div class="card-footer" style="position: relative">
                                        <?= Html::a('',
                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                            ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php /*БЛОК РЕСТОРАНЫ */?>
    <?php if (!empty($restaurants)) { ?>
        <div class="row">
            <div class="col-md-12">
                <div class="thumbnail">
                    <div class="box-business">
                        <a href="<?= Url::toRoute(['place/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                            <div class="box-business-heading">
                                <div class="box-business-heading-title">
                                    <h2 class="business-name mdc-typography mdc-typography--headline5"><?= Yii::t('frontend', 'Restaurants')?></h2>
                                </div>
                                <div class="box-business-heading-button">
                                    <span class="mdc-button mdc-ripple-upgraded">Смотреть все</span>
                                </div>
                            </div>
                        </a>
                        <div class="clearfix"></div>
                        <?php foreach ($restaurants as $place) {
                            $place->checkOpeningHours = $place->checkOpeningHours(); ?>
                            <div class="listing col-xs-6 col-md-4 col-lg-3">
                                <div class="thumbnail">
                                    <?php if(!empty($place->business->videos)) :?>
                                        <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                    <?php endif; ?>
                                    <div class="favorites add-to-favorites" data-business_id="<?= $place->business->id ?>">
                                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                                        <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                                    </div>
                                    <? $modelBusiness = $place->business; ?>
                                    <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                                        <div class="images">
                                            <div class="slider">
                                                <?php foreach ($place->business->businessPhotos as $key => $photo) { ?>
                                                    <div>
                                                        <?php
                                                        $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $place->business->businessPhotos[$key]['path'],
                                                                'w' => 537,
                                                                'h' => 302,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) . "'>";
                                                        ?>

                                                        <?= Html::a($slidePhoto,
                                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                                            ['class' => 'count_clicks', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <span>Ресторан &mdash; <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?></span>
                                    <?php } ?>
                                    <div class="caption" style="position: relative">
                                        <?= Html::a('',
                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                            ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                        <div class="h2"><?= $place->name ?><span class="paragraph-end"></span></div>
                                        <div class="h3"><?= $place->address ?></div>
                                        <div class="time">
                                            <span class="glyphicon glyphicon-time" aria-hidden="true" style="color: rgb(51,51,51); position: relative; top: 2px;"></span>
                                            <?= ' ' . $place->checkOpeningHours; ?>
                                        </div>
                                        <?/*<div class="rooms">
                                        <?php
                                            echo 'Комнат: ' . $place->rooms . ' · Спальных мест: ' . $place->guests;
                                        ?>
                                    </div>
                                    <span class="price"><?= Yii::$app->formatter->asCurrency($place->price) ?></span>*/?>
                                    </div>
                                    <div class="card-footer" style="position: relative">
                                        <?= Html::a('',
                                            ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                            ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php /*БЛОК ЗАГОРОДНЫЕ ДОМА */?>
    <?php if (!empty($homesteads)) { ?>
        <div class="row">
            <div class="col-md-12">
                <div class="thumbnail">
                    <div class="box-business">
                        <a href="<?= Url::toRoute(['homestead/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                            <div class="box-business-heading">
                                <div class="box-business-heading-title">
                                    <h2 class="business-name mdc-typography--headline5"><?= Yii::t('frontend', 'Vacation Homes')?></h2>
                                </div>
                                <div class="box-business-heading-button">
                                    <span class="mdc-button mdc-ripple-upgraded">Смотреть все</span>
                                </div>
                            </div>
                        </a>
                        <div class="clearfix"></div>
                        <?php foreach ($homesteads as $homestead) { ?>
                            <div class="listing col-xs-6 col-md-4 col-lg-3">
                                <?php if(!empty($homestead->business->videos)) :?>
                                    <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                                <?php endif; ?>
                                <div class="thumbnail">
                                    <? $modelBusiness = $homestead->business; ?>
                                    <?php if (isset($modelBusiness->photos[0]['path'])) { ?>
                                        <div class="images">
                                            <div class="slider">
                                                <?php foreach ($homestead->business->businessPhotos as $key => $photo) { ?>
                                                    <div>
                                                        <?php
                                                        $slidePhoto = "<img class='lazy-load' data-lazy='" . Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => $homestead->business->businessPhotos[$key]['path'],
                                                                'w' => 537,
                                                                'h' => 302,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) . "'>";
                                                        ?>

                                                        <?= Html::a($slidePhoto,
                                                            ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                                            ['class' => 'count_clicks', 'target' => "_blank"]); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <span>Усадьба посуточно &mdash; <?= htmlspecialchars($homestead->address, ENT_QUOTES) ?>, <?= htmlspecialchars($homestead->business->city->name, ENT_QUOTES) ?></span>
                                    <?php } ?>
                                    <div>
                                        <?= Html::a('',
                                            ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                        <div class="card__primary">
                                            <h3 class="card__title mdc-typography mdc-typography--headline6"><?= $homestead->name ?><span class="paragraph-end"></span></h3>
                                            <h4 class="card__subtitle mdc-typography mdc-typography--subtitle2"><?= $homestead->address ?></h4>
                                        </div>
                                        <div class="card__secondary mdc-typography mdc-typography--body2">
                                            <?php echo 'Спальных мест: ' . $homestead->guests ?>
                                        </div>
                                        <div class="caption" style="padding: 0 1.5rem">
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
                                    </div>
                                    <div class="card-footer" style="position: relative">
                                        <?= Html::a('',
                                            ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                            ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php /*БЛОК ОТЕЛИ */?>
    <?php if (!empty($hotels)) { ?>
            <div class="mdc-card category-block">
                <div class="category-block-header">
                    <h2 class="business-name mdc-typography mdc-typography--headline5">Отели</h2>
                    <?php echo Html::a('Смотреть все',[ 'hotel/city', 'slug' => $city->slug], ['class' => 'mdc-button mdc-ripple-upgraded']) ?>
                </div>
                <div class="mdc-layout-grid__inner">
                    <?php foreach ($hotels as $hotel) { ?>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
                            <div class="mdc-card category-block-card">
                                <div class="mdc-card__primary-action category-block-card__primary-action mdc-ripple-upgraded">
                                    <?php try {
                                        $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $hotel->business->businessPhotos[0]['path'],
                                            'w' => 537,
                                            'h' => 302,
                                            'fit' => 'crop',
                                            'q' => 85,
                                        ], true);
                                    } catch (\yii\base\InvalidConfigException $e) {
                                    } ?>
                                    <div class="mdc-card__media mdc-card__media--16-9 category-block-card__media" style="background-image: url('<?php echo $backgroundImageURL ?>')"></div>
                                    <div class="category-block-card__primary">
                                        <h3 class="category-block-card__title mdc-typography mdc-typography--headline6"><?php echo $hotel->name ?></h3>
                                        <h4 class="category-block-card__subtitle mdc-typography mdc-typography--subtitle2"><?php echo $hotel->business->city->name . ', ' . mb_strtolower(mb_substr($hotel->address, 0, 1)) . mb_substr($hotel->address, 1) ?></h4>
                                    </div>
                                    <div class="category-block-card__secondary mdc-typography mdc-typography--body2">
                                        <?php echo strlen($hotel->description) >= 90
                                            ? substr($hotel->description, 0, strpos($hotel->description, ' ', 90)) . '...'
                                            : $hotel->description;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
    <?php } ?>
</div>
