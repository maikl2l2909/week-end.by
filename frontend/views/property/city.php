<?php
/**
 * @var $this yii\web\View
 * @var $cityDistrictsAndNeighbourhoods
 * @var $city common\models\City
 * @var $searchModel frontend\models\search\PropertySearch;
 * @var $properties common\models\Property
 * @var $pagination $dataProvider->pagination
 * @var $groupFilterLinks array|mixed
 * @var $queryParams array|mixed
 * @var $viewParam array
 * @var $randomFilterLinks array|mixed
 * @var $favoriteArray array|mixed
 * @var $category null|static
 * @var $zoom \common\models\Zoom
 * @var $buttonSearchText string
 * @var $minPriceForMicrodata
 * @var $maxPriceForMicrodata
 * @var $currencyTable array|ExchangeRatesDaily
 * @var $property common\models\Property
 */

use drmabuse\slick\SlickWidget;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\helpers\Url;

$this->title = Yii::t('frontend', 'Vacation rentals');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
$this->params['breadcrumbs'][] = $this->title;

$this->params['header'] = 'Квартиры на сутки в ' . $city->prepositional;

$this->registerCssFile(appendTimestamp('css/property-city.css'), ['depends' => [FrontendAsset::class]]);
\frontend\assets\LazyLoadAsset::register($this);

$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

// Если не задан в SEO-модуле
$this->title = (isset($seotoolsMetaData['title']) && !empty(trim($seotoolsMetaData['title']))) ?
    trim($seotoolsMetaData['title']) :
    'Квартиры посуточно в ' . $city->prepositional . ' - снять квартиру на сутки без посредников, недорого | Уикенд.бай';
$defaultDescription = (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) ?
    trim($seotoolsMetaData['description']) :
    'Аренда квартир посуточно ' . $city->name . '. ' . 'Без посредников, прямые контактные данные хозяев. Здесь вы можете легко снять квартиру на сутки в ' . $city->prepositional . '.';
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
$this->registerJsFile('/js/count_clicks.js', ['depends' => [\frontend\assets\FrontendAsset::class]]);
?>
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

<?php /* Header */
$this->beginBlock('header') ?>
<span id="GeneralCityTitle"
      data-city-id="<?= $city->id ?>"
      data-slug="<?= $city->slug . '/kvartiry-na-sutki' ?>">
      <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
      trim($seotoolsMetaData['h1_heading']) :
      "Квартиры на сутки в " . $city->prepositional ?>
</span>
<?php $this->endBlock() ?>

<?php /* Filter */
$this->beginBlock('filter');
echo $this->render('_search', [
    'model' => $searchModel,
    'slug' => $city->slug,
    'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
    'queryParams' => $queryParams,
    'city' => $city,
    'propertySearchFormData' => $propertySearchFormData,
    'buttonSearchText' => $buttonSearchText,
]);
$this->endBlock();

$this->beginBlock('sub-categories');
echo $this->render('_sub-categories', ['city' => $city]);
$this->endBlock();

$this->beginBlock('filter-links');
echo $this->render('_filter', [
    'randomFilterLinks' => $randomFilterLinks,
    'groupFilterLinks' => $groupFilterLinks,
    'citySlug' => $city->slug,
    'categorySlug' => $category->name_eng,
]);
$this->endBlock();

$this->beginBlock('sorting');
echo $this->render('_sorting', [
    'model' => $searchModel,
    'citySlug' => $city->slug,
]);
$this->endBlock();
?>

<?php $this->beginBlock('grid-of-cards') ?>
<div class="grid-of-cards__inner mdc-layout-grid__inner">
    <?php foreach ($properties as $property) { ?>
        <div class="listing mdc-layout-grid__cell--span-4 mdc-layout-grid__cell--span-6-desktop">
            <div class="grid-card mdc-card mdc-card--outlined">
                <div class="mdc-card__primary-action" tabindex="0">
                    <?php if (!empty($property->business->videos)) :?>
                        <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                    <?php endif; ?>
                    <div class="favorites add-to-favorites" data-business_id="<?= $property->business->id ?>">
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                    </div>
                    <?php if (isset($property->business->businessPhotos[0]['path'])) { ?>
                    <div id="carouselExampleControls<?= $property->id ?>" class="carousel slide carousel-fade" data-ride="carousel" data-interval="false">
                        <?php $i = 0; ?>
                            <div class="carousel-inner" role="listbox">
                                <?php foreach ($property->business->businessPhotos as $key => $photo) { ?>
                                    <div class="item <?= $i ?: 'active'; ?>">
                                        <img class="lazyload" data-src="<?= Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $property->business->businessPhotos[$key]['path'],
                                                'w' => 537,
                                                'h' => 302,
                                                'fit' => 'crop',
                                                'or' => 0,
                                                'q' => 85,
                                            ], true) ?>">
                                    </div>
                                <?php $i++; } ?>
                            </div>
                        <!-- Left and right controls -->
                        <a class="left carousel-control" href="#carouselExampleControls<?= $property->id ?>" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left" style="font-size: 20px;"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="right carousel-control" href="#carouselExampleControls<?= $property->id ?>" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right" style="font-size: 20px;"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                    <?php } else { ?>
                        <img src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>" alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                    <?php } ?>
                    <div class="grid-card__primary">
                        <h2 class="grid-card__title mdc-typography mdc-typography--headline6"><?= $property->address ?></h2>
                        <h3 class="grid-card__subtitle mdc-typography--subtitle2">
                            <?php if ($property->business->subwayStations) { ?>
                                <img class="lazy-load" style="width: 18px; height: 18px;" src="/img/Moscow-metro-logo.svg" alt="Логотип метрополитена">
                                <?= $property->business->subwayStations[0]->name .
                                    ($property->distanceToMetro ? ' (' . number_format($property->distanceToMetro, 2, ',', ',') .' км)' : ''); ?>
                            <?php } ?>
                            <div><?php $property->printLocation(); ?></div>
                        </h3>
                    </div>
                    <div class="grid-card__secondary mdc-typography mdc-typography--body2">
                        <div class="rooms">
                            <?php $roomCountWithName = ($property->rooms == 100) ? 'Студия' : 'Комнат: ' . $property->rooms; ?>
                            <?php echo $roomCountWithName . ' · Спальных мест: ' . $property->guests ?>
                        </div>
                        <span class="price"><?= $exchangeRate ?
                                Yii::$app->formatter->asCurrency($property->price / $exchangeRate) :
                                Yii::$app->formatter->asCurrency($property->price)
                            ?></span> за ночь
                    </div>
                    <a href="<?= Url::to(['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug]) ?>" data-click_position="<?= $clickPositions[$property->id]?>" target="_blank" class="count_clicks card_link"></a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<?php $this->endBlock() ?>

<?php $this->beginBlock('pagination') ?>
<?php try {
    echo LinkPager::widget(['pagination' => $pagination]);
} catch (Exception $e) {
} ?>
<?php $this->endBlock() ?>

<?php $this->beginBlock('city-map') ?>
    <?php echo $this->render('map', [
        'placemarkData' => $placemarkData,
        'centerMapPosition' => $centerMapPosition,
        'cityZoom' => $cityZoom,
    ]) ?>
<?php $this->endBlock() ?>

