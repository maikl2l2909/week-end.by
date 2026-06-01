<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\models\search\StomatologySearch */
/* @var $form yii\widgets\ActiveForm */

?>

<div class="property-search">

    <?php $form = ActiveForm::begin([
        'action' => ['city', 'citySlug' => $slug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <?php // echo $form->field($model, 'guests')->textInput(['placeholder' => 'Гостей'])->label(false); ?>

    <?php // echo $form->field($model, 'rooms')->textInput(['placeholder' => 'Комнат'])->label(false); ?>

    <?php //echo $form->field($model, 'cityDistrictsAndNeighbourhoods')->dropDownList($cityDistrictsAndNeighbourhoods,
        //['prompt' => 'Район']
    //)->label(false); ?>

    <?= $form->field($model, 'installment')->checkbox() ?>

    <?= $form->field($model, 'children')->checkbox() ?>

    <?= $form->field($model, 'halva')->checkbox() ?>

    <?php // echo $form->field($model, 'id') ?>

    <?php // echo $form->field($model, 'slug') ?>

    <?php // echo $form->field($model, 'address') ?>

    <?php // echo $form->field($model, 'district') ?>

    <?php // echo $form->field($model, 'price') ?>

    <?php // echo $form->field($model, 'email') ?>

    <?php // echo $form->field($model, 'phone1') ?>

    <?php // echo $form->field($model, 'phone2') ?>

    <?php // echo $form->field($model, 'owner_name') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'city_id') ?>

    <?php // echo $form->field($model, 'city_district_id') ?>

    <?php // echo $form->field($model, 'metro_station_id') ?>

    <?php // echo $form->field($model, 'client_id') ?>

    <?php // echo $form->field($model, 'lat') ?>

    <?php // echo $form->field($model, 'lng') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'viewed_at') ?>

    <?php // echo $form->field($model, 'position') ?>

    <?php // echo $form->field($model, 'click_position') ?>

    <div class="form-group" style="vertical-align: top;">
        <?= Html::submitButton(Yii::t('frontend', 'Find'), ['class' => 'btn']) ?>
        <?//= Html::resetButton(Yii::t('frontend', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
