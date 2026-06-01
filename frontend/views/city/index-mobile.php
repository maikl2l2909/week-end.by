<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 07.02.2018
 * Time: 12:14
 */

/* @var $this yii\web\View */
/* @var $city common\models\City */
/* @var $properties common\models\Property */
/* @var $places common\models\Place;  */
/* @var $stomatology common\models\stomatology */

use common\models\Business;
use common\models\PlaceType;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $city->name;
//$this->params['breadcrumbs'][] = $this->title;
//$city->photos[0]['path']
$this->registerCssFile(appendTimestamp('css/city-index.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [\frontend\assets\FrontendAsset::className()]]);
//\frontend\assets\LazyLoadAsset::register($this);
?>

<!-- ВРЕМЕННЫЙ РЕДИРЕКТ ОБЛАСТНЫХ ГОРОДОВ, КРОМЕ МИНСКА, СРАЗУ НА ГОРОД/КВАРТИРЫ -->
<?php if ($city->slug != 'minsk') {
    return Yii::$app->getResponse()->redirect(Url::toRoute(['property/city', 'citySlug' => $city->slug]));
} ?>
<style>
    .box-business-heading-title {
        padding: 16px 0 16px 16px;
    }
    .box-business-heading-button {
        padding-right: 16px;
    }
</style>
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
                        <h1><?= Yii::t('frontend', 'Recreation and entertainment in') . ' ' . $city->prepositional; ?></h1>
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

<?php if (!empty($properties)) { ?>
    <div class="row">
        <?php \drmabuse\slick\SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
        <div class="col-md-12">
            <div class="thumbnail">
                <div class="box-business">
                    <a href="<?= Url::toRoute(['property/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                        <div class="box-business-heading">
                            <div class="box-business-heading-title">
                                <h2 class="business-name mdc-typography mdc-typography--headline6"><?= Yii::t('frontend', 'Vacation rentals')?></h2>
                            </div>
                            <div class="box-business-heading-button">
                                <span class="mdc-button mdc-button--unelevated">Все</span>
                            </div>
                        </div>
                    </a>
                    <div class="clearfix"></div>
                    <?php foreach ($properties as $property) { ?>
                        <div class="listing col-xs-6 col-md-4 col-lg-3">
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
                                                    <?= \yii\helpers\Html::a($slidePhoto,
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
                                    <?= \yii\helpers\Html::a('',
                                        ['property/listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                        ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    <div class="h2 address"><?= $property->address ?><span class="paragraph-end"></span></div>
                                    <div class="rooms">
                                        <?php echo 'Комнат: ' . $property->rooms . ' · Спальных мест: ' . $property->guests ?>
                                    </div>
                                    <span class="price"><?= $property->price && $exchangeRate ?
                                            Yii::$app->formatter->asCurrency($property->price / $exchangeRate) :
                                            Yii::$app->formatter->asCurrency($property->price)
                                        ?></span>
                                </div>
                                <div class="card-footer" style="position: relative">
                                    <?= \yii\helpers\Html::a('',
                                        ['property/listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                        ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    <span class="btn">Подробнее</span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php if (!empty($cafes)) { ?>
    <div class="row">
        <div class="col-md-12">
            <div class="thumbnail">
                <div class="box-business">
                    <a href="<?= Url::toRoute(['place/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                        <div class="box-business-heading">
                            <div class="box-business-heading-title">
                                <h2 class="business-name mdc-typography mdc-typography--headline6"><?= Yii::t('frontend', 'Cafes')?></h2>
                            </div>
                            <div class="box-business-heading-button">
                                <span class="mdc-button mdc-button--unelevated">Все</span>
                            </div>
                        </div>
                    </a>
                    <div class="clearfix"></div>
                    <?php foreach ($cafes as $place) {
                        $place->checkOpeningHours = $place->checkOpeningHours(); ?>
                        <div class="listing col-xs-6 col-md-4 col-lg-3">
                            <div class="thumbnail">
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

                                                    <?= \yii\helpers\Html::a($slidePhoto,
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
                                    <?= \yii\helpers\Html::a('',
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
                                    <?= \yii\helpers\Html::a('',
                                        ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                        ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                    <span class="btn">Подробнее</span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php if (!empty($restaurants)) { ?>
    <div class="row">
        <div class="col-md-12">
            <div class="thumbnail">
                <div class="box-business">
                    <a href="<?= Url::toRoute(['place/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                        <div class="box-business-heading">
                            <div class="box-business-heading-title">
                                <h2 class="business-name mdc-typography mdc-typography--headline6"><?= Yii::t('frontend', 'Restaurants')?></h2>
                            </div>
                            <div class="box-business-heading-button">
                                <span class="mdc-button mdc-button--unelevated">Все</span>
                            </div>
                        </div>
                    </a>
                    <div class="clearfix"></div>
                    <?php foreach ($restaurants as $place) {
                        $place->checkOpeningHours = $place->checkOpeningHours(); ?>
                        <div class="listing col-xs-6 col-md-4 col-lg-3">
                            <div class="thumbnail">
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

                                                    <?= \yii\helpers\Html::a($slidePhoto,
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
                                    <?= \yii\helpers\Html::a('',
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
                                    <?= \yii\helpers\Html::a('',
                                        ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                        ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-position' => $place->clickPosition, 'target' => "_blank"]); ?>
                                    <span class="btn">Подробнее</span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php if (!empty($homesteads)) { ?>
    <div class="row">
        <div class="col-md-12">
            <div class="thumbnail">
                <div class="box-business">
                    <a href="<?= Url::toRoute(['homestead/city', 'citySlug' => $city->slug])?>" class="box-business-a">
                        <div class="box-business-heading">
                            <div class="box-business-heading-title">
                                <h2 class="business-name mdc-typography mdc-typography--headline6"><?= Yii::t('frontend', 'Vacation Homes')?></h2>
                            </div>
                            <div class="box-business-heading-button">
                                <span class="mdc-button mdc-button--unelevated">Все</span>
                            </div>
                        </div>
                    </a>
                    <div class="clearfix"></div>
                    <?php foreach ($homesteads as $homestead) { ?>
                        <div class="listing col-xs-6 col-md-4 col-lg-3">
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

                                                    <?= \yii\helpers\Html::a($slidePhoto,
                                                        ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                                        ['class' => 'count_clicks', 'target' => "_blank"]); ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <span>Усадьба посуточно &mdash; <?= htmlspecialchars($homestead->address, ENT_QUOTES) ?>, <?= htmlspecialchars($homestead->business->city->name, ENT_QUOTES) ?></span>
                                <?php } ?>
                                <div class="caption" style="position: relative">
                                    <?= \yii\helpers\Html::a('',
                                        ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                        ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    <div class="h2 address"><?= $homestead->name ?><span class="paragraph-end"></span></div>
                                    <h4 class="card__subtitle mdc-typography mdc-typography--subtitle2"><?= $homestead->address ?></h4>
                                    <div class="rooms">
                                        <?php echo 'Спальных мест: ' . $homestead->guests ?>
                                    </div>
                                    <?php if(!empty($homestead->price_per_guest)) { ?>
                                        <span class="price"><?= Yii::$app->formatter->asCurrency($homestead->price_per_guest) ?>/за человека</span>
                                    <? } ?>
                                    <?php if(!empty($homestead->price_per_house)) { ?>
                                        <span class="price"><?= Yii::$app->formatter->asCurrency($homestead->price_per_house) ?>/за дом</span>
                                    <? } ?>
                                </div>
                                <div class="card-footer" style="position: relative">
                                    <?= \yii\helpers\Html::a('',
                                        ['homestead/listing', 'slug' => $homestead->slug, 'citySlug' => $homestead->business->city->slug],
                                        ['class' => 'count_clicks link-wrapper', 'target' => "_blank"]); ?>
                                    <span class="btn">Подробнее</span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

