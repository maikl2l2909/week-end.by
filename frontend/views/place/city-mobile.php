<?php
/* @var $this yii\web\View */
/* @var $city common\models\city */
/* @var $places common\models\place */
/* @var $pagination $dataProvider->pagination */
/* @var $groupFilterLinks array|mixed */
/* @var $placeTypeName  */
/* @var $cuisine array|\common\models\Cuisine[]|\yii\db\ActiveRecord[] */
/* @var $viewParam array */
/* @var $placeTypeId  */
/* @var $searchModel \frontend\models\search\PlaceSearch */
/* @var $randomFilterLinks array|mixed */
/* @var $favoriteArray array|mixed */
/* @var $category null|static */
/* @var $metroStation array|\common\models\Cuisine[]|\yii\db\ActiveRecord[] */
/* @var $zoom Zoom */


use common\models\Zoom;
use \common\widgets\BreadcrumbsMicrodata;
use frontend\assets\FrontendAsset;
use frontend\assets\MobileFormsAsset;

$this->registerCssFile(appendTimestamp('css/city.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/card.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/materialize.css'), ['depends' => [FrontendAsset::class]]);
$this->registerCssFile(appendTimestamp('css/place-city-mobile.css'), ['depends' => [FrontendAsset::class]]);
//$this->registerJsFile(appendTimestamp('js/tabJs.js'), ['depends' => [FrontendAsset::class]]);
//\frontend\assets\LazyLoadAsset::register($this);
//JivositeAsset::register($this);

// Canonical URL
$seootolsRoute = Yii::$app->seotools->getRoute();
$seotoolsMetaData = Yii::$app->seotools->getMeta($seootolsRoute);

\Yii::$app->view->registerLinkTag(['rel' => 'canonical', 'href' => $seootolsRoute]);

$this->title = (isset($seotoolsMetaData['title']) && !empty(trim($seotoolsMetaData['title']))) ?
    trim($seotoolsMetaData['title']) :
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

$this->registerJsFile('/js/count_clicks.js', ['depends' => [\frontend\assets\FrontendAsset::class]]);
MobileFormsAsset::register($this);
?>

<?php $this->params['path'] = '/' . $city->slug . '/kafe-i-restorany-na-karte' ?>

<?php $this->beginBlock('header') ?>
<span id="GeneralCityTitle"
      data-city-id="<?= $city->id ?>"
      data-slug="<?= $city->slug . '/kafe-i-restorany' ?>">
    <?= (isset($seotoolsMetaData['h1_heading']) && !empty(trim($seotoolsMetaData['h1_heading']))) ?
    trim($seotoolsMetaData['h1_heading']) :
        Yii::t('frontend', 'Cafes and Restaurants') . ' в ' . $city->prepositional ?>
</span>
<?php $this->endBlock(); ?>

<div class="row">
    <?php /* Filter */
    $this->beginBlock('filter');
    echo $this->render('_search-mobile', [
        'model' => $searchModel,
        'cuisine' => $cuisine,
        'slug' => $city->slug,
        'metroStation' => $metroStation,
        'placeSearchFormData' => $placeSearchFormData,
        'buttonSearchText' => $buttonSearchText,
    ]);
    $this->endBlock(); ?>

    <?php /* Subcategories */
    $this->beginBlock('sub-categories');
    echo $this->render('_filter-mobile', [
        'randomFilterLinks' => $randomFilterLinks,
        'groupFilterLinks' => $groupFilterLinks,
        'citySlug' => $city->slug,
        'categorySlug' => $category->name_eng,
    ]);
    $this->endBlock(); ?>

    <div class="listings col-md-12 col-lg-8">
        <?php /* Sorting */
        $this->beginBlock('sorting');
        echo $this->render('_sorting-mobile', [
            'model' => $searchModel,
            'citySlug' => $city->slug,
        ]);
        $this->endBlock(); ?>
        <div class="row">
            <?php \drmabuse\slick\SlickWidget::widget(require './../config/slickWidgetParamsInit.php') ?>
            <?php foreach ($places as $place) {
                $place->checkOpeningHours = $place->checkOpeningHours(); ?>
                <div class="listing col-sm-6 col-xlg-4">
                    <div class="thumbnail">
                        <?php if(!empty($place->business->videos)) :?>
                            <div class="youtube-label"><i class="fab fa-youtube"></i></div>
                        <?php endif; ?>
                        <div class="favorites add-to-favorites" data-business_id="<?= $place->business->id ?>">
                            <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-active' : 'fav-no-active' ?>">favorite</i>
                            <i class="material-icons <?= in_array($place->business->id, $favoriteArray) ? 'fav-no-active' : 'fav-active' ?>">favorite_border</i>
                        </div>
                        <?php if (isset($place->business->businessPhotos[0]['path'])) { ?>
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

                                            <?= \yii\helpers\Html::a($slidePhoto, [
                                                    'place/listing',
                                                    'citySlug' => $place->business->city->slug,
                                                    'placeSlug' => $place->slug,
                                                ],
                                                [
                                                    'class' => 'count_clicks',
                                                    'data-id' => $place->id,
                                                    'data-click_position' => $clickPositions[$place->id],
                                                    'data-position' => $place->clickPosition,
                                                    'title' => $place->name,
                                                    'target' => "_blank"
                                                ]); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } else { ?>
                            <?= \yii\helpers\Html::a('', ['place/listing', 'citySlug' => $place->business->city->slug, 'placeSlug' => $place->slug],
                                ['class' => 'count_clicks', 'data-id' => $place->id, 'data-click_position' => $clickPositions[$place->id], 'data-position' => $place->clickPosition, 'target' => "_blank"]) ?>

                            <img class="lazy-load" src="<?= Yii::getAlias('@frontendUrl') . '/img/no_image.png'?>"
                                 alt="Квартира посуточно &mdash; <?= htmlspecialchars($place->address, ENT_QUOTES) ?>, <?= htmlspecialchars($place->business->city->name, ENT_QUOTES) ?>">
                        <?php } ?>

                        <div class="caption" style="position: relative">
                            <?= \yii\helpers\Html::a('', [
                                'place/listing',
                                'citySlug' => $place->business->city->slug,
                                'placeSlug' => $place->slug
                            ], ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-click_position' => $clickPositions[$place->id], 'data-position' => $place->clickPosition, 'target' => "_blank"]) ?>
                            <div class="h2"><?= $place->name ?><span class="paragraph-end"></span></div>
                            <div class="h3"><i class="fa fa-map-marker" style="margin-right: 8px"></i><?= $place->address ?></div>
                                <?php
                                $total = count($place->cuisine);
                                $counter = 0;
                                ?>
                                <? if (isset($place->cuisine) && !empty($place->cuisine)) {?>
                                    <div class="h3"><?= Yii::t('frontend', 'Cuisine'); ?>:
                                    <? foreach ($place->cuisine as $key => $cuisine) {
                                        $counter++;
                                        if ($counter == $total) {
                                            // делаем что-либо с последним элементом...
                                            echo $cuisine->name . '.';
                                        } else {
                                            // делаем что-либо с каждым элементом
                                            echo $cuisine->name . ', ';
                                        }
                                    } ?>
                                        <span class="paragraph-end"></span>
                                    </div>
                                <? } else { ?>
                                    <div class="h3" style="visibility: hidden;">
                                        <?= Yii::t('frontend', 'Cuisine'); ?>: Не указана.
                                    </div>
                                <? } ?>

                            <div class="time"><span class="glyphicon glyphicon-time" aria-hidden="true" style="color: rgb(51,51,51); position: relative; top: 2px;"></span> <?= $place->checkOpeningHours; ?></div>

                        </div>
                        <div class="card-footer" style="position: relative">
                            <?= \yii\helpers\Html::a('', [
                                'place/listing',
                                'citySlug' => $place->business->city->slug,
                                'placeSlug' => $place->slug],
                                ['class' => 'count_clicks link-wrapper', 'data-id' => $place->id, 'data-click_position' => $clickPositions[$place->id], 'data-position' => $place->clickPosition, 'target' => "_blank"]) ?>
                            <span class="btn">Подробнее</span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <!-- Pagination -->
        <div class='row pagination-hide'>
            <div class='col-sm-8' style="text-align: center;">
                <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?>
            </div>
        </div>
    </div>
</div>

