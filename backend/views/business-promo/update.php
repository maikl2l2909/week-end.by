<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\BusinessPromo */

$this->title = Yii::t('frontend', 'Update {modelClass}: ', [
    'modelClass' => 'Business Promo',
]) . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Business Promos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');
?>
<div class="business-promo-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
    ]) ?>

</div>
