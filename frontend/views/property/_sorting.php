<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->registerJs("
    $('#filterForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY); ?>

<div class="filter-block">
    <?php

    $form = ActiveForm::begin([
        'id' => 'filterForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $citySlug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]);

    if (Yii::$app->controller->action->id != 'city-map') {
        echo $form->field($model, 'sort')
            ->dropDownList(['price' => 'По цене (по возрастанию)', '-price' => 'По цене (по убыванию)'], ['prompt' => 'Сортировка'])
            ->label(false);
    }
    ActiveForm::end(); ?>
</div>