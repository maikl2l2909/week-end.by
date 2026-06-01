<?php

use frontend\assets\AccountAsset;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $modelBusiness common\models\Business */

$this->title = Yii::t('frontend', 'Photos') . ": $model->address";
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Properties'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');

$this->registerCssFile(appendTimestamp('/css/account-property-photo.css'), [
    'depends' => AccountAsset::class
]);
?>
<div class="property-update">

    <?= $this->render('_photoForm', [
        'modelBusiness' => $modelBusiness,
    ]) ?>

</div>
