<?php

use yii\helpers\Html;

/* @var $this yii\web\View
 * @var $model common\models\Homestead
 * @var $cities [] common\models\City
 */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'Update listing') . ": $model->address";
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Flats'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->address, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');
?>
<div class="homestead-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBusiness' => $modelBusiness,
        'modelBusinessPhone' => $modelBusinessPhone,
        'cities' => $cities,
        'modelVideo' => $modelVideo,
    ]) ?>

</div>
