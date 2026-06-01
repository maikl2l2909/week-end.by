<?php

use yii\helpers\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\City */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="city-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'prepositional')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->checkbox() ?>

    <?= $form->field($model, 'lat')->textInput() ?>

    <?= $form->field($model, 'lng')->textInput() ?>

    <?= $form->field($model, 'zoom')->textInput() ?>
    
    <?= $form->field($model, 'ads_per_page')->textInput() ?>
    
    <?= $form->field($model, 'recommended_price1')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'recommended_price2')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'recommended_price3')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'recommended_price4')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'h1_header')->textInput() ?>

    <?= $form->field($model, 'order_sort')->textInput() ?>

    <?= $form->field($model, 'photos')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ]);
    ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
