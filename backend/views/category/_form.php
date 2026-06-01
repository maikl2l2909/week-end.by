<?php

use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Category;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\Category */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="category-form">

    <?php $form = ActiveForm::begin([
        'enableClientValidation' => false,
        'enableAjaxValidation' => true,
    ]); ?>

    <?php echo $form->errorSummary($model) ?>

    <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'name_eng')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'status')->checkbox() ?>

    <?php echo $form->field($model, 'parent_id')
        ->dropDownList(ArrayHelper::map(Category::find()->all(), 'id', 'name'), ['prompt' => '']) ?>

    <div class="form-group">
        <?php echo Html::submitButton(
            $model->isNewRecord
                ? FAS::icon('save').' '.Yii::t('backend', 'Create')
                : FAS::icon('save').' '. Yii::t('backend', 'Save Changes'),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
