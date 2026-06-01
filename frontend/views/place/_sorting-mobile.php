<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->registerCss("@media (max-width: 760px){ .col-xs-12, .col-lg-8{ width: 100% } }");

$this->registerJs("
    $('#filterForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY); ?>
<div class="sort-block">
    <?php
    $form = ActiveForm::begin([
        'id' => 'filterForm',
        'class' => 'col-md-12',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $citySlug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]);
    if ( !isset(Yii::$app->request->get()['sort']) )
        $model->sort = 'actually';;
    echo $form->field($model, 'sort')
        ->radioList(['actually' => 'По актуальности', 'name' => 'От А до Я', '-name' => 'От Я до А'],
            [
                'unselect' => null,
                'item' => function ($index, $label, $name, $checked, $value) {
                    return Html::radio($name, $checked, ['value' => $value, 'id' => $index, 'class' => 'radio-sorting']) .
                        '<label for=' . $index . '><span>' . $label . '</span></label>';
                },
            ]
        )
        ->label(false);

    ActiveForm::end(); ?>
</div>