<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\jui\DatePicker;

/* @var $this yii\web\View */
/* @var $model common\models\Invoice */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="invoice-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="mdc-layout-grid__inner">
        <div class="mdc-layout-grid__cell">
            <h2 class="mdc-typography mdc-typography--headline6">Информация</h2>

            <?php echo $form->errorSummary($model); ?>

            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
                    <?php echo $form->field($model, 'client_id')->textInput() ?>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-3">
                    <?php echo $form->field($model, 'total')->textInput(['maxlength' => true]) ?>
                </div>

                <?php echo $form->field($model, 'billed_at')->hiddenInput()->label(false) ?>
                <!--<div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php /*echo $form->field($model, 'billed_at')->widget(DatePicker::class, [
                        'language' => 'ru',
                        'dateFormat' => 'yyyy-MM-dd',
                        'options' => ['class' => 'form-control'],
                    ]) */?>
                </div>-->

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php echo $form->field($model, 'due_date')->widget(DatePicker::class, [
                        'language' => 'ru',
                        'dateFormat' => 'yyyy-MM-dd',
                        'options' => ['class' => 'form-control'],
                    ]) ?>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php echo $form->field($model, 'paid_at')->widget(DatePicker::class, [
                        'language' => 'ru',
                        'dateFormat' => 'yyyy-MM-dd',
                        'options' => ['class' => 'form-control'],
                    ]) ?>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php echo $form->field($model, 'payment_type')->dropDownList([\common\models\Invoice::NAL => 'Нал', \common\models\Invoice::BEZNAL => 'Безнал']) ?>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                    <?php echo $form->field($model, 'status')->checkbox() ?>
                </div>

                <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                    <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>
                </div>
            </div>
        </div>

        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8">
            <h2 class="mdc-typography mdc-typography--headline6">Периоды</h2>

            <?php if ($model->isNewRecord) { ?>

                <?php foreach ($periods as $index => $period) { ?>
                    <div class="mdc-layout-grid__inner">
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2">
                            <?php echo $form->field($period, "[$index]business_id") ?>
                        </div>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2">
                            <?php echo $form->field($period, "[$index]start_date")->widget(DatePicker::class, [
                                'language' => 'ru',
                                'dateFormat' => 'yyyy-MM-dd',
                                'options' => ['class' => 'form-control'],
                            ]) ?>
                        </div>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2">
                            <?php echo $form->field($period, "[$index]end_date")->widget(DatePicker::class, [
                                'language' => 'ru',
                                'dateFormat' => 'yyyy-MM-dd',
                                'options' => ['class' => 'form-control'],
                            ]) ?>
                        </div>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-2">
                            <?php echo $form->field($period, "[$index]total") ?>
                        </div>
                        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-4">
                            <?php echo $form->field($period, "[$index]description") ?>
                        </div>
                    </div>
                <?php } ?>

            <?php } ?>
        </div>
    </div>


    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
