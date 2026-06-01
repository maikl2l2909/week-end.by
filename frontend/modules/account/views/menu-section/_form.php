<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\MenuSection */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="menu-section-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo Yii::$app->request->get('menu_id') ? $form->field($model, 'menu_id')->hiddenInput(['value'=>Yii::$app->request->get('menu_id'),'readOnly'=> true])->label(false) : $form->field($model, 'menu_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?//= $form->field($model, 'menu_id')->textInput(['value' => $model->id]) ?>

    <?php // echo $form->field($model, 'created_at')->textInput() ?>

    <?php // echo $form->field($model, 'updated_at')->textInput() ?>

    <?php // echo $form->field($model, 'created_by')->textInput() ?>

    <?php // echo $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Create') : Yii::t('frontend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
