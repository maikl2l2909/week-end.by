<?php

use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\Business $model
 * @var common\models\Category[] $categories
 */
?>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'enableAjaxValidation' => true,
]) ?>
    <div class="card">
        <div class="card-body">
            <?php echo $form->errorSummary($model) ?>
            <?php echo $form->field($model, 'category_id')->dropDownList(ArrayHelper::map(
                $categories,
                'id',
                'name'
            ), ['prompt' => '']) ?>

            <?php echo $form->field($model, 'business_object_id') ?>

            <?php echo $form->field($model, 'client_id') ?>

            <?php echo $form->field($model, 'city_id')->dropDownList(ArrayHelper::map(
                $cities,
                'id',
                'name'
            ), ['prompt' => '']) ?>

            <?php echo $form->field($model, 'status')->checkbox() ?>
        </div>
        <div class="card-footer">
            <?php echo Html::submitButton(
                $model->isNewRecord? FAS::icon('save').' '.Yii::t('backend', 'Create'):FAS::icon('save').' '. Yii::t('backend', 'Save Changes'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>