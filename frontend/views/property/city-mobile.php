<?php
/* @var $this yii\web\View */
/* @var $cityDistrictsAndNeighbourhoods */
/* @var $city common\models\city */
/* @var $searchModel frontend\models\search\PropertySearch;  */
/* @var $pagination $dataProvider->pagination */
/* @var $groupFilterLinks array|mixed */
/* @var $queryParams array|mixed */
/* @var $viewParam array */
/* @var $randomFilterLinks array|mixed */
/* @var $favoriteArray array|mixed */
/* @var $category null|static */
/* @var $zoom Zoom */
/* @var $buttonSearchText string */

/**
 * @var \common\models\Property[] $properties
 */

use common\models\Zoom;
use common\widgets\BreadcrumbsMicrodata;
use frontend\assets\Bootstrap4CarouselAsset;
use frontend\assets\FrontendAsset;
use frontend\assets\LazyLoadAsset;
use frontend\assets\OwlCarousel;
use yii\helpers\Html;
use yii\helpers\Url;
use frontend\assets\MobileFormsAsset;
use yii\widgets\LinkPager;

OwlCarousel::register($this);
Bootstrap4CarouselAsset::register($this);
LazyLoadAsset::register($this);
MobileFormsAsset::register($this);

$this->title = Yii::t('frontend', 'Vacation rentals');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('css/property-city-mobile.css'), ['depends' => [FrontendAsset::class]]);
//$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [FrontendAsset::className()]]);
//\frontend\assets\LazyLoadAsset::register($this);
$this->registerJsFile('/js/count_clicks.js', ['depends' => [\frontend\assets\FrontendAsset::class]]);

$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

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

$this->params['path'] = '/' . $city->slug . '/kvartiry-na-sutki-na-karte';

?>


<?php /* Header */
$this->beginBlock('header') ?>
<span
    id="GeneralCityTitle"
    data-city-id="<?= $city->id ?>"
    data-slug="<?= $city->slug . '/kvartiry-na-sutki' ?>">
    <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
        trim($seotoolsMetaData['h1_heading']) :
        "Квартиры на сутки в " . $city->prepositional ?>
</span>
<?php $this->endBlock(); ?>

<?php /* Filter */
$this->beginBlock('filter'); ?>
<?php echo $this->render('_search-mobile', [
    'model' => $searchModel,
    'slug' => $city->slug,
    'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
    'queryParams' => $queryParams,
    'city' => $city,
    'propertySearchFormData' => $propertySearchFormData,
    'buttonSearchText' => $buttonSearchText,
]);
$this->endBlock();

/* Subcategories */
$this->beginBlock('sub-categories');
echo $this->render('_sub-categories-mobile', [
    'randomFilterLinks' => $randomFilterLinks,
    'city' => $city,
    'groupFilterLinks' => $groupFilterLinks,
    'citySlug' => $city->slug,
    'categorySlug' => $category->name_eng,
]);
$this->endBlock();

/* Sorting */
$this->beginBlock('sorting');
echo $this->render('_sorting-mobile', [
    'model' => $searchModel,
    'citySlug' => $city->slug,
    'city' => $city,
]);
$this->endBlock();

/* Grid of Cards */
$this->beginBlock('grid-of-cards'); ?>
<div class="mdc-layout-grid__inner">
    <?php foreach ($properties as $property) { ?>
        <div class="mdc-layout-grid__cell--span-8-tablet mdc-layout-grid__cell--span-4-phone">
            <div class="grid-card mdc-card mdc-card--outlined" style="position: relative;">
                <a target="_blank" class="card_link count_clicks" data-click_position="<?= $clickPositions[$property->id] ?>" href="<?= Url::to(['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug])?>"></a>
                <div class="mdc-card__primary-action" tabindex="0">
                    <div class="favorites add-to-favorites" data-business_id="<?= $property->business->id ?>">
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                        <i class="material-icons <?= in_array($property->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                    </div>
                    <?php if (isset($property->business->businessPhotos[0]['path'])) { ?>
                        <div id="carouselExampleControls_<?=$property->id;?>" class="carousel slide"  data-interval="false">
                            <div class="carousel-inner">
                                <?php foreach ($property->business->businessPhotos as $key => $photo) { ?>

                                    <div class="carousel-item <?php if($key == 0) echo ' active'?>">
                                        <?php $slidePhoto = Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $property->business->businessPhotos[$key]['path'],
                                            'w' => 480,
                                            'h' => 270,
                                            'fit' => 'crop',
                                            'or' => 0,
                                            'q' => 85,
                                        ], true); ?>
                                        <?php echo Html::a('<img data-src="' . $slidePhoto . '" class="d-block lazyload" alt="' . $property->address . '">',
                                            ['listing', 'slug' => $property->slug, 'citySlug' => $property->business->city->slug],
                                            ['class' => 'count_clicks', 'target' => "_blank", 'data-click_position' => $clickPositions[$property->id]]
                                        )?>
                                    </div>
                                <?php } ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls_<?=$property->id;?>" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls_<?=$property->id;?>" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    <?php } else { ?>
                        <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>"
                             alt="Квартира посуточно &mdash; <?= htmlspecialchars($property->address, ENT_QUOTES) ?>, <?= htmlspecialchars($property->business->city->name, ENT_QUOTES) ?>">
                    <?php } ?>
                    <div class="grid-card__primary" style="padding-bottom: 0">
                        <h2 class="grid-card__title mdc-typography mdc-typography--headline6"><?= $property->address ?><span class="paragraph-end"></span></h2>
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
                </div>
                <div class="mdc-card__actions">
                    <span class="mdc__label">Подробнее</span>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<?php $this->endBlock() ?>

<?php /* Pagination */
$this->beginBlock('pagination');
try {
    echo LinkPager::widget(['pagination' => $pagination]);
} catch (Exception $e) {
}
$this->endBlock(); ?>

<?php //Внедрение микроразметки для страниц категорий ?>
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
