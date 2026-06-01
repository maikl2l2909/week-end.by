<?php
/**
 * @var $ad Business
 * @var $category Category
 * @var $cities City[]
 * @var $cityDistricts array
 * @var $neighbourhoods array
 */

use account\assets\AccountAsset;
use common\models\Business;
use common\models\Category;
use common\models\City;
use yii\helpers\Inflector;

$this->registerCssFile(appendTimestamp('/css/my-ads-update.css'), [
        'depends' => [
            AccountAsset::class,
//            \trntv\filekit\widget\UploadAsset::class
        ]
]);
$titleBusiness = isset($model->name) ? $model->name : $model->address;

$this->title = Yii::t('account', 'Update') . ': '
        . Yii::t('account', Inflector::camel2words($category->name_eng)) . ": " . $titleBusiness;

?>

<?= $this->render("../" . $category->name_eng . "/_form.php", [
    'cities' => $cities,
    'cityDistricts' => $cityDistricts,
    'metroStation' => $metroStation,
    'model' => $model,
    'ad' => $ad,
    'businessPhones' => $businessPhones,
    'modelVideo' => $modelVideo,
    'neighbourhoods' => $neighbourhoods,
    'placeType' => $placeType,
    'textJSLat' => $textJSLat,
    'textJSLng' => $textJSLng,
]) ?>
