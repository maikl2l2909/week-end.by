<?php

use account\assets\AccountAsset;
use common\models\Business;
use common\models\Category;
use common\models\City;
use common\models\CityDistrict;
use common\models\Neighbourhood;
use yii\helpers\Inflector;

/**
 * @var $ad Business
 * @var $category Category
 * @var $cities City[]
 * @var $cityDistricts CityDistrict[]
 * @var $neighbourhoods Neighbourhood[]
 */

$this->registerCssFile(appendTimestamp('/css/my-ads-create.css'), [
    'depends' => AccountAsset::class
]);

$queryParams = Yii::$app->request->getQueryParams();
$this->title = Yii::t('account', 'New Ad') . ': '
    . Yii::t('account', Inflector::camel2words($category->name_eng));
?>

<div class="property-create">

    <?= $this->render("../" . $category->name_eng . "/_form.php", [
        'model' => $model,
        'ad' => $ad,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'businessPhones' => $businessPhones,
        'modelVideo' => $modelVideo,
        'city_id' => $city_id,
        'category' => $category,
        'textJSLat' => $textJSLat,
        'textJSLng' => $textJSLng,
    ]) ?>
</div>
