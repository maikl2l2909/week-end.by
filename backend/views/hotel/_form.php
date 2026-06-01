<?php

use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $business common\models\Business */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="hotel-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>

    <?php echo $form->field($business, 'city_id')->textInput() ?>

    <?php echo $form->field($business, 'status')->checkbox() ?>

    <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?php echo $form->field($model, 'city_district_id')->textInput() ?>

    <?php echo $form->field($model, 'neighbourhood_id')->textInput() ?>

    <?php echo $form->field($model, 'metro_station_id')->textInput() ?>

    <?php echo $form->field($model, 'lat')->textInput() ?>

    <?php echo $form->field($model, 'lng')->textInput() ?>

    <?php echo $form->field($model, 'position')->textInput() ?>

    <?php echo $form->field($model, 'show_on_city_page')->textInput() ?>

    <?= $form->field($business, 'photos')->widget(
        Upload::class,
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 20000000, // 20 MiB
            'maxNumberOfFiles' => 50
        ]);
    ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
