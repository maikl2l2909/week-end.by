<?php
/* @var $this yii\web\View */
/* @var $city common\models\city */
/* @var $pagination $dataProvider->pagination */
/* @var $groupFilterLinks array|mixed */
/* @var $searchModel frontend\models\search\PlaceSearch;  */
/* @var $queryParams array|mixed */
/* @var $randomFilterLinks array|mixed */
/* @var $favoriteArray array|mixed */
/* @var $category null|static */
/* @var $zoom \common\models\Zoom */
/* @var $buttonSearchText string */

use frontend\assets\FrontendAsset;
use yii\widgets\Breadcrumbs;
use frontend\assets\MobileFormsAsset;

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/place-city-mobile.css'), ['depends' => [FrontendAsset::class]]);

$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

// Если не задан в SEO-модуле
$this->title = (isset($seotoolsMetaData['title']) && !empty(trim($seotoolsMetaData['title']))) ?
    trim($metadata['title']) :
    Yii::t('frontend', $translateTitle ?? 'Cafes and Restaurants');
$defaultDescription = (isset($seotoolsMetaData['description']) && !empty(trim($seotoolsMetaData['description']))) ?
    trim($seotoolsMetaData['description']) :
    'Лучшие ' . mb_strtolower(Yii::t('frontend', $translateTitle  ?? 'Cafes and Restaurants')) . ' города ' . $city->name . ' куда можно сходить. Описание с фото и ценами на Weekend.by.';
if (isset($metadata['description'])) {
    Yii::$app->view->registerMetaTag(['name' => 'og:description', 'content' => '🍽️ ' . $seotoolsMetaData['description']], 'og:description');
} else {
    Yii::$app->view->registerMetaTag(['name' => 'og:description', 'content' => '🍽️ ' . $defaultDescription], 'og:description');
}
$checkDb = true;
$setCanonical = false;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription
], $setCanonical, $checkDb);
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', $city->name), 'url' => ['city/index', 'citySlug' => $city->slug]];
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs('
    $(".count_clicks").click(function(){
       Cookies.set("redirect", true);
    })
');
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
            <a href="<?= '/' . $city->slug . '/kafe-i-restorany' ?>" style="color: #797979;"><span>Список</span></a>
        </div>
        <div class="tab-2 col-xs-6 tab-active">
            <span>Карта</span>
        </div>
    </div>

    <div class="col-md-12 col-lg-8" style="clear: both;">
        <h1 style="padding-top: 0" id="GeneralCityTitle" data-city-id="<?= $city->id ?>"  data-slug="<?= $city->slug . '/kafe-i-restorany-na-karte' ?>">
            <?php if (isset($seotoolsMetaData['h1_heading']) && !empty($seotoolsMetaData['h1_heading'])) {
                echo $seotoolsMetaData['h1_heading'];
            } else if (isset($city->h1_header) && $city->h1_header != '') {
                echo $city->h1_header;
            } else {
                echo Yii::t('frontend', 'Cafes and Restaurants') . " в $city->prepositional";
            } ?>
        </h1>
    </div>

    <div class="btns-group">
        <button class="mdc-button mdc-button--outlined" type="button" data-toggle="modal" data-target="#filtersModal">
            Фильтры
        </button>
    </div>

    <?php echo $this->render('_search-mobile', [
        'model' => $searchModel,
        'cuisine' => $cuisine,
        'slug' => $city->slug,
        'metroStation' => $metroStation,
        'placeSearchFormData' => $placeSearchFormData,
        'buttonSearchText' => $buttonSearchText,
        'queryParams' => $queryParams,
        'city' => $city,
        'onMapStatus' => true
    ]); ?>

    <div class="col-lg-4" style="display: flex; flex-direction: column; ">
        <?php echo $this->render('map', [
            'placemarkData' => $placemarkData,
            'centerMapPosition' => $centerMapPosition,
            'cityZoom' => $cityZoom,
        ]); ?>
    </div>
</div>