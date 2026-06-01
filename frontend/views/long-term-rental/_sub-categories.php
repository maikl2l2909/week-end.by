<?php
/**
 * @var $this View
 * @var $city City
 */

use common\models\City;
use common\models\Property;
use yii\helpers\Html;
use yii\web\View;

/**
 *
 * @param int $cityId
 * @param int $roomsCount
 *
 * @return int
 * @todo Вынести запросы в БД в хелпер?
 */
$getSubCategoryResultsCount = function ($cityId, $roomsCount) {
    return \frontend\models\search\LongTermRentalSearch::find()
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
    $subCategoryItemContent .= "<span style='color: rgba(0,0,0,.54); margin-left: 8px;'>{$resultsCount}</span>";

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

<ul>
    <?php echo $subCategoriesContent; ?>
</ul>