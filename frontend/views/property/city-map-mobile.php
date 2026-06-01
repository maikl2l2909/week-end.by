<?php
/* @var $this yii\web\View */
/* @var $cityDistrictsAndNeighbourhoods */
/* @var $city common\models\city */
/* @var $searchModel frontend\models\search\PropertySearch;  */
/* @var $properties common\models\property */
/* @var $pagination $dataProvider->pagination */
/* @var $groupFilterLinks array|mixed */
/* @var $queryParams array|mixed */
/* @var $viewParam array */
/* @var $randomFilterLinks array|mixed */
/* @var $favoriteArray array|mixed */
/* @var $category null|static */
/* @var $zoom \common\models\Zoom */
/* @var $buttonSearchText string */

use frontend\assets\FrontendAsset;
use yii\widgets\Breadcrumbs;
use frontend\assets\MobileFormsAsset;

$this->title = 'Квартиры на сутки на карте';
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/property-city-mobile.css'), ['depends' => [FrontendAsset::class]]);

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
MobileFormsAsset::register($this);
?>
<!-- Breadcrumbs -->
<div class="row">
    <div class="col-sm-8">
        <?php try {
            echo Breadcrumbs::widget([
                'homeLink' => ['label' => 'Главная', 'url' => '/'],
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                'options' => [
                    'class' => 'breadcrumb',
                    'style' => 'background-color: transparent; padding-left: 0'
                ]
            ]);
        } catch (Exception $e) {
        } ?>
    </div>
</div>
<div class="row">
    <div class="visible-xs col-xs-12" style="z-index: 1000">
        <div class="tab-1 col-xs-6">
            <a href="<?= '/' . $city->slug . '/kvartiry-na-sutki' ?>" style="color: #797979;"><span>Список</span></a>
        </div>
        <div class="tab-2 col-xs-6 tab-active">
            <span>Карта</span>
        </div>
    </div>

    <div class="col-md-12 col-lg-8" style="clear: both;">
        <h1 style="padding-top: 0" id="GeneralCityTitle" data-city-id="<?= $city->id ?>"  data-slug="<?= $city->slug . '/kvartiry-na-sutki-na-karte' ?>">
            <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
            trim($seotoolsMetaData['h1_heading']) :
            "Квартиры на сутки в " . $city->prepositional ?>
        </h1>
    </div>

    <div class="btns-group">
        <button class="mdc-button mdc-button--outlined" type="button" data-toggle="modal" data-target="#filtersModal">
            Фильтры
        </button>

        <?php echo $this->render('_search-mobile', [
            'model' => $searchModel,
            'slug' => $city->slug,
            'cityDistrictsAndNeighbourhoods' => $cityDistrictsAndNeighbourhoods,
            'queryParams' => $queryParams,
            'city' => $city,
            'propertySearchFormData' => $propertySearchFormData,
            'buttonSearchText' => $buttonSearchText,
            'onMapStatus' => true
        ]); ?>
    </div>

        <?php echo $this->render('_sorting-mobile', [
            'model' => $searchModel,
            'citySlug' => $city->slug,
            'city' => $city,
        ]); ?>

    <div class="col-lg-4" style="display: flex; flex-direction: column; ">
        <?php echo $this->render('map', [
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
        ]); ?>
    </div>
</div>