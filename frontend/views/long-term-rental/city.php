<?php
/**
 * @var yii\web\View $this
 * @var City $city
 * @var \common\models\Category $category
 * @var array $randomFilterLinks
 * @var array $groupFilterLinks
 * @var \common\models\LongTermRental[] $properties
 */

use common\helpers\SmartDateTimeFormatHelper;
use common\models\City;
use frontend\assets\FrontendAsset;
use yii\helpers\Url;

$this->registerCssFile(appendTimestamp('/css/long-term-rental-city.css'), [
    'depends' => FrontendAsset::class
]);

$this->title = Yii::t('frontend', 'Long Term Rentals');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
$this->params['breadcrumbs'][] = $this->title;
$this->params['header'] = 'Квартиры на длительный срок в ' . $city->prepositional;
$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

// Если не задан в SEO-модуле
$this->title = (isset($seotoolsMetaData['title']) && !empty(trim($seotoolsMetaData['title']))) ?
    trim($seotoolsMetaData['title']) :
    'Квартиры на длительный срок в ' . $city->prepositional . ' - снять квартиру на длительный срок без посредников, недорого | Уикенд.бай';
$defaultDescription = (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) ?
    trim($seotoolsMetaData['description']) :
    'Аренда квартир на длительный срок ' . $city->name . '. ' . 'Без посредников, прямые контактные данные хозяев. Здесь вы можете легко снять квартиру на длительный срок в ' . $city->prepositional . '.';
$checkDb = true;
$setCanonical = false;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], $setCanonical, $checkDb);

if (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) {
    Yii::$app->view->registerMetaTag(['name' => 'og:description', 'content' => '🌆 ️' . $seotoolsMetaData['description']], 'og:description');
} else {
    Yii::$app->view->registerMetaTag(['name' => 'og:description', 'content' => '🌆 ️' . $defaultDescription], 'og:description');
}
$this->params['path'] = '/' . $city->slug . '/arenda-kvartir-na-dlitelniy-srok-na-karte'; ?>

<?php if(!empty($properties)): //Внедрение микроразметки для страниц категорий ?>
<div itemscope="" itemtype="http://schema.org/Product" style="visibility: hidden">
    <h2 itemprop="name" class="hidden"><?= $this->title; ?></h2>
    <p itemprop="description" class="hidden"><?= $defaultDescription; ?></p>
    <div itemprop="offers" itemscope="" itemtype="http://schema.org/AggregateOffer">
        <span itemprop="offerCount"><?= count($properties); ?></span>
        <span class="hidden" itemprop="priceCurrency">BYN</span>
        <span itemprop="lowPrice"><?= $minPriceForMicrodata; ?></span>
        <span itemprop="highPrice"><?= $maxPriceForMicrodata; ?></span>
    </div>
</div>
<?php endif; ?>

<?php $this->beginBlock('header') ?>
<span id="GeneralCityTitle"
      data-city-id="<?= $city->id ?>"
      data-slug="<?= $city->slug . '/arenda-kvartir-na-dlitelniy-srok' ?>">
      <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
          trim($seotoolsMetaData['h1_heading']) :
          "Квартиры на длительный срок в " . $city->prepositional ?>
</span>
<?php $this->endBlock() ?>

<?php $this->beginBlock('sorting');
echo $this->render('_sorting', [
'model' => $searchModel,
'citySlug' => $city->slug,
]);
$this->endBlock();

$this->beginBlock('sub-categories');
echo $this->render('_sub-categories', ['city' => $city]);
$this->endBlock();

if ($randomFilterLinks) {
    $this->beginBlock('filter-links');
        echo $this->render('_filter', [
            'randomFilterLinks' => $randomFilterLinks,
            'groupFilterLinks' => $groupFilterLinks,
            'citySlug' => $city->slug,
            'categorySlug' => $category->name_eng,
        ]);
    $this->endBlock();
} ?>

<?php $this->beginBlock('grid-of-cards') ?>

<div class="grid-of-cards__inner mdc-layout-grid__inner">
    <?php foreach ($properties as $property) {
        if ($property->business->businessPhotos) {?>
        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12-desktop">
            <div class="mdc-card mdc-card--outlined list-card">
                <div class="mdc-card__primary-action list-card__primary-action mdc-ripple-upgraded">
                    <a target="_blank"
                       class="list-card__link"
                       href="<?= Url::to(['view', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug]) ?>"></a>
                    <?php $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => $property->business->businessPhotos[0]['path'],
                        'w' => 592, //480, //296
                        'h' => 404, //270, //202
                        'fit' => 'crop',
                        'q' => 85,
                    ], true) ?>
                    <div class="mdc-card__media mdc-card__media--square list-card__media"
                         style="background-image: url('<?php echo $backgroundImageURL ?>')">
                        <div class="favorites add-to-favorites" data-business_id="<?= $property->business->id ?>" style="margin-top: 16px">
                            <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                            <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                        </div>
                    </div>
                    <div class="list-card__content">
                        <div class="list-card__primary">
                            <div class="list-card__header">
                                <h2 class="hidden-xs list-card__title mdc-typography mdc-typography--headline6"><?= $property->address ?></h2>
                                <h2 class="visible-xs list-card__title mdc-typography mdc-typography--subtitle1"><?= $property->address ?></h2>
                                <h3 class="hidden-xs list-card__subtitle mdc-typography mdc-typography--subtitle2">
                                    <?php if($property->subwayStations) {?>
                                        <img class="header-card__subway-stations--icon"
                                             src="/img/Moscow-metro-logo.svg"
                                             alt="Логотип метрополитена"
                                             title="метро" width="18px" height="18px">
                                        <?= $property->subwayStations[0]->name ?><span> · </span>
                                    <? } ?>
                                    <?php if(isset($property->neighbourhood->name)) { ?>
                                        <?= $property->neighbourhood->name ?><span> · </span>
                                    <? } ?>
                                    <?php if(isset($property->cityDistrict->name)) { ?>
                                        <?= $property->cityDistrict->name ?>
                                    <? } ?>
                                </h3>
                                <h3 class="visible-xs list-card__subtitle mdc-typography mdc-typography--body2">
                                    <?php if($property->subwayStations) { ?>
                                        <img class="header-card__subway-stations--icon"
                                             src="/img/Moscow-metro-logo.svg"
                                             alt="Логотип метрополитена"
                                             title="метро" width="18px" height="18px">
                                        <?= $property->subwayStations[0]->name ?><span> · </span>
                                    <? } ?>
                                    <?php if(isset($property->neighbourhood->name)) { ?>
                                        <?= $property->neighbourhood->name ?><span> · </span>
                                    <? } ?>
                                    <?php if(isset($property->cityDistrict->name)) { ?>
                                        <?= $property->cityDistrict->name ?>
                                    <? } ?>
                                </h3>
                            </div>
                            <div class="hidden-xs list-card__price mdc-typography mdc-typography--headline6">
                                <?= Yii::$app->formatter->asCurrency($property->price/$usdCurrency->value, $usdCurrency->code) ?>
                                <div class="list-card__price-caption mdc-typography--caption"><?= Yii::$app->formatter->asCurrency($property->price) ?> </div>
                            </div>
                        </div>
                        <div class="hidden-xs list-card__secondary mdc-typography mdc-typography--body2">
                            <?php echo $property->rooms == 100 ? 'Студия' : 'Комнат: ' . $property->rooms ?>
                            <?php if($property->floor) { ?>
                                <span> · </span><?= $property->floor?>/<?= $property->floors_number?> этаж
                            <?php } ?>
                            <?php if($property->room_area) { ?>
                                <span> · </span><?= $property->room_area ?> м²
                            <? } ?>
                            <br>
                            <span title="Дата подачи объявления">
                                <?php echo SmartDateTimeFormatHelper::go($property->business->created_at) ?>
                            </span>

                            <div style="display: none;">
                                ЭЛЕМЕНТЫ КАРТОЧКИ:
                                + адрес
                                + метро + расстояние
                                + цена (цена в $?)
                                + кол-во комнат
                                + дата подачи
                                агентство + комиссия
                                + этаж/этажность <br>
                                + площадь
                                + часть описания
                                кнопка? <br>
                            </div>
                        </div>
                        <div class="visible-xs list-card__secondary mdc-typography mdc-typography--caption">
                            <?php echo $property->rooms == 100 ? 'Студия' : 'Комнат: ' . $property->rooms ?>
                            <?php if($property->floor) { ?>
                                <span> · </span><?= $property->floor?>/<?= $property->floors_number?> этаж
                            <?php } ?>
                            <span> · </span><?php echo $property->room_area ?> м²
                            <br>
                            <span title="Дата подачи объявления">
                                <?php echo SmartDateTimeFormatHelper::go($property->business->created_at) ?>
                            </span>
                        </div>
                        <div class="list-card__tertiary">
                            <div class="hidden-xs list-card__description mdc-typography mdc-typography--body2">
                                <?php echo mb_strimwidth($property->description, 0, 150, '...') ?>
                            </div>
                            <div class="visible-xs list-card__price mdc-typography mdc-typography--subtitle1">
                                <?php echo $property->price ?> руб.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }
    } ?>
</div>

<?php $this->endBlock() ?>

<?php $this->beginBlock('city-map') ?>
<?php echo $this->render('map', [
    'placemarkData' => $placemarkData,
    'centerMapPosition' => $centerMapPosition,
    'cityZoom' => $cityZoom,
]) ?>
<?php $this->endBlock() ?>

