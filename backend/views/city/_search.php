<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\CitySearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="city-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'slug') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'prepositional') ?>

    <?= $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'lat') ?>

    <?php // echo $form->field($model, 'lng') ?>

    <?php // echo $form->field($model, 'zoom') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'active_places_count') ?>

    <?php // echo $form->field($model, 'ads_per_page') ?>
    
    <?php // echo $form->field($model, 'average_price1') ?>

    <?php // echo $form->field($model, 'average_price2') ?>

    <?php // echo $form->field($model, 'average_price3') ?>

    <?php // echo $form->field($model, 'average_price4') ?>

    <?php // echo $form->field($model, 'recommended_price1') ?>

    <?php // echo $form->field($model, 'recommended_price2') ?>

    <?php // echo $form->field($model, 'recommended_price3') ?>

    <?php // echo $form->field($model, 'recommended_price4') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
