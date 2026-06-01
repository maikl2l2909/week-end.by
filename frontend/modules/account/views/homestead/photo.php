<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $modelBusiness common\models\Business */

$this->title = Yii::t('frontend', 'Photos') . ": $model->name";
//$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Places'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');
?>
<div class="property-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_photoForm', [
        'modelBusiness' => $modelBusiness,
    ]) ?>

</div>
