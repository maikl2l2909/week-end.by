<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->registerJs("
    $('#filterForm').change(function() { 
       $(this).submit();
    });
", \yii\web\View::POS_READY);
if (Yii::$app->controller->action->id != 'city-map') { ?>
<div class="sort-block">
    <?php
    $form = ActiveForm::begin([
        'id' => 'filterForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $citySlug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]);
    if ( !isset(Yii::$app->request->get()['sort']) )
        $model->sort = 'actually';
    echo $form->field($model, 'sort')
        ->radioList(['actually' => 'По актуальности', 'price' => 'По возрастанию цены', '-price' => 'По убыванию цены'],
        [
            'unselect' => null,
            'item' => function ($index, $label, $name, $checked, $value) {
                return Html::radio($name, $checked, ['value' => $value, 'id' => $index, 'class' => 'radio-sorting']) .
                    '<label for=' . $index . '><span>' . $label . '</span></label>';
            },
        ])
        ->label(false);

    ActiveForm::end(); ?>
</div>
<? } ?>