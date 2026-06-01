<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;
use common\models\Business;

/* @var $this yii\web\View */
/* @var $businessPositionModels common\models\BusinessPosition [] */
/* @var $form yii\widgets\ActiveForm */
/* @var $cities \common\models\City [] */
/* @var $businessCategories \common\models\Category [] */

$categoryPlace = Business::CATEGORY_PLACE;

$this->registerJs("
    $(\"body\").on('change', \"select[data-name='businessCategory']\", function () {
        if ($(this).val() == $categoryPlace) {
            $(this).parent().parent().siblings(\".subcategory\").show();
        } else {
            $(this).parent().parent().siblings(\".subcategory\").hide();
        }
    });
");
?>

<div class="business-position-form">

    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>

    <div class="panel panel-default">
        <div class="panel-heading"><h4><i class="glyphicon glyphicon-envelope"></i>Позиции бизнесов</h4></div>
        <div class="panel-body">
            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.container-items', // required: css class selector
                'widgetItem' => '.item', // required: css class
                //'limit' => 4, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $businessPositionModels[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'full_name',
                    'address_line1',
                    'address_line2',
                    'city',
                    'state',
                    'postal_code',
                ],
            ]); ?>

            <div class="container-items"><!-- widgetContainer -->
                <?php foreach ($businessPositionModels as $i => $businessPositionModel): ?>
                    <div class="item panel panel-default"><!-- widgetBody -->
                        <div class="panel-heading">
                            <h3 class="panel-title pull-left">Позиция бизнеса</h3>
                            <div class="pull-right">
                                <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                                <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-body">
                            <?php
                            // necessary for update action.
                            if (! $businessPositionModel->isNewRecord) {
                                echo Html::activeHiddenInput($businessPositionModel, "[{$i}]id");
                            }
                            ?>
                            <div class="row">
                                <div class="col-md-2">
                                    <?= $form->field($businessPositionModel, "[{$i}]city_id")->dropDownList(\yii\helpers\ArrayHelper::map($cities, 'id', 'name'), ['prompt' => 'Выберите город']); ?>
                                </div>
                                <div class="col-md-2">
                                    <?= $form->field($businessPositionModel, "[{$i}]category_id")->dropDownList(\yii\helpers\ArrayHelper::map($businessCategories, 'id', 'name'), ['prompt' => 'Выберите категорию', 'data' => ['name' => 'businessCategory']]); ?>
                                </div>
                                <div class="col-md-1 subcategory" style="display: none;">
                                    <?= $form->field($businessPositionModel, "[{$i}]subcategory_id")->dropDownList($placeType, ['prompt' => '']); ?>
                                </div>
                                <div class="col-md-1">
                                    <?= $form->field($businessPositionModel, "[{$i}]type")->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-1">
                                    <?= $form->field($businessPositionModel, "[{$i}]price")->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-1">
                                    <?= $form->field($businessPositionModel, "[{$i}]next_price")->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-1">
                                    <?= $form->field($businessPositionModel, "[{$i}]unique")->dropDownList([1 => 'Да', 0 => 'Нет'], ['prompt' => '']); ?>
                                </div>
                                <div class="col-md-2">
                                    <?= $form->field($businessPositionModel, "[{$i}]count_free_adverts")->textInput(['maxlength' => true]) ?>
                                </div>
                            </div><!-- .row -->
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Create', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
