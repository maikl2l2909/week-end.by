<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $modelBusiness common\models\Business */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="property-form">

    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($modelBusiness, 'photos')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ])->label(Yii::t('frontend', 'Photos'));
    ?>

    <div class="form-group">
        <?= Html::submitButton($modelBusiness->isNewRecord ? Yii::t('frontend', 'Add') : Yii::t('frontend', 'Save'), ['class' => $modelBusiness->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
