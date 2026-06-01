<?php
/**
 * @var $this View
 * @var $city City
 */

use common\models\City;
use common\models\FilterLinks;
use common\models\Property;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;

/**
 *
 * @param int $cityId
 * @param int $roomsCount
 *
 * @return int
 * @todo Вынести запросы в БД в хелпер?
 */
$this->registerCssFile(appendTimestamp('css/filter.css'), [
    'depends'  => FrontendAsset::class,
    'position' => View::POS_HEAD,
]);
$getSubCategoryResultsCount = function ($cityId, $roomsCount) {
    return Property::find()
        ->joinWith(['business'])
        ->where([
            'business.status' => STATUS_ACTIVE,
            'business.city_id' => $cityId,
            'rooms' => $roomsCount,
        ])
        ->groupBy('id')
        ->count();
};

/**
 *
 * @param string $categoryName
 * @param int $roomsCount
 * @param int $resultsCount
 *
 * @return string
 */
$getSubCategoryItemContent = function ($categoryName, $roomsCount, $resultsCount) use ($city) {
    $subCategoryItemContent = Html::a($categoryName, ['city', 'citySlug' => $city->slug, 'rooms' => $roomsCount], ['class' => 'profile-link']);
    $subCategoryItemContent .= "<span style='color: rgba(0,0,0,.6); margin-left: 8px;'>{$resultsCount}</span>";

    return "<li>{$subCategoryItemContent}</li>";
};

/** @var array */
$subCategories = [
    100 => 'Студии',
    1 => 'Однокомнатные',
    2 => 'Двухкомнатные',
    3 => 'Трёхкомнатные',
    4 => 'Четырёхкомнатные',
    5 => 'Пятикомнатные',
];

/** @var int */
$subCategoryIndex = 0;

/** @var string */
$subCategoriesContent = '';

foreach ($subCategories as $roomsCount => $categoryName) {
    $resultsCount = $getSubCategoryResultsCount($city->id, $roomsCount);

    if (!$resultsCount) {
        continue;
    }

    $subCategoriesContent .= $getSubCategoryItemContent($categoryName, $roomsCount, $resultsCount);
}

?>
<ul class="list-sub-catigories">
    <?php echo $subCategoriesContent; ?>
</ul>
<?php if ($randomFilterLinks) { ?>
    <div class="random-filter-links">

        <!-- случайные ссылки -->
        <div class="col-md-11 col-sm-12 col-xs-12">
            <div class="random-filter-links__overflow">
                <ul class="list-inline list-unstyled random-filter-links__list">
                    <?php foreach ($randomFilterLinks as $anchor => $alias) { ?>
                        <li class="random-filter-links__item">
                            <a class="random-filter-links__link" href="<?php echo FilterLinks::createUri($citySlug, $categorySlug, $alias); ?>">
                                <span class="random-filter-links__text">
                                    <?php echo $anchor; ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <!-- кнопка -->
        <div class="col-sm-12 col-xs-12 filter-links-button__container">
            <button data-toggle="collapse"
                  data-target=".group-filter-links"
                  class="filter-links-button mdc-button">
                <span class="filter-links-button__text"><?= Yii::t('frontend' ,'More filters')?></span>
            </button>
        </div>
    </div>

    <!-- ссылки по группам -->
    <div class="collapse group-filter-links">
        <?php foreach ($groupFilterLinks as $groups => $group) { ?>
            <div class="col-md-3 col-sm-6 col-xs-6">
                <ul class="list-unstyled group-filter-links__list">
                    <?php foreach ($group as $anchor => $alias) { ?>
                        <li class="group-filter-links__item">
                            <a class="group-filter-links__link" href="<?php echo FilterLinks::createUri($citySlug, $categorySlug, $alias); ?>">
                                <span class="group-filter-links__text">
                                    <?php echo $anchor ?>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </div>
<?php } ?>
