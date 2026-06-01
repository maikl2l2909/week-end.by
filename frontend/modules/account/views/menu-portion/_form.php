<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\MenuPortion */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="menu-portion-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo Yii::$app->request->get('menu_item_id') ? $form->field($model, 'menu_item_id')->hiddenInput(['value'=>Yii::$app->request->get('menu_item_id'), 'readOnly'=> true])->label(false) : $form->field($model, 'menu_item_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?//= $form->field($model, 'menu_item_id')->textInput() ?>
    
    <?= $form->field($model, 'price')->textInput() ?>

    <?= $form->field($model, 'unit')->textInput(['maxlength' => true]) ?>

    <?/*= $form->field($model, 'created_at')->textInput() */?><!--

    <?/*= $form->field($model, 'updated_at')->textInput() */?>

    <?/*= $form->field($model, 'created_by')->textInput() */?>

    --><?/*= $form->field($model, 'updated_by')->textInput() */?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend','Create') : Yii::t('frontend','Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
