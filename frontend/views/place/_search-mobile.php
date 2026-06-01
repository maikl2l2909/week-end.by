<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\models\search\PlaceSearch */
/* @var $form yii\widgets\ActiveForm */
/* @var $buttonSearchText string */
/* @var $placeTypeName string */

\frontend\assets\PlaceSearchFormAsset::register($this);

foreach ($placeSearchFormData as $fieldName => $fieldValue) {
    $model->{$fieldName} = $fieldValue;
}
?>

<div class="modal fade modal-mobile" tabindex="-1" role="dialog" aria-labelledby="filtersModalLabel" id="filtersModal">
    <?php $form = ActiveForm::begin([
        'id' => 'PlaceSearchForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $slug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-btn-block">
                <button type="button" class="close btn-filter" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="width: 30px;">&times;</span></button>
            </div>
            <div class="modal-title-block">
                <h4 class="modal-title">Фильтры</h4>
            </div>
            <?= Html::a('Сбросить', \yii\helpers\Url::to([$slug . '/kafe-i-restorany' .  (isset($onMapStatus) ? '-na-karte' : '')]), [
                'style' => 'height: 38px;',
                'class' => 'mdc-button mdc-button--outlined',
                'id' => 'clearSearchParams'
            ]); ?>
        </div>
        <div class="modal-body">

            <?= $form->field($model, 'name', ['options' => ['class' => 'form-group']])
                ->textInput(['placeholder' => 'Введите название'])
                ->label("Название"); ?>

            <hr/>

            <?= $form->field($model, 'cuisine_id', ['options' => ['class' => 'form-group']])
                    ->radioList(\yii\helpers\ArrayHelper::map($cuisine, 'id', 'name'), [
                            'item' => function ($index, $label, $name, $checked, $value) {
                                return '<div class="radio"><label>' . Html::radio($name, $checked, ['value' => $value, 'class' => 'radio-btn']) . '<span>' . $label . '</span></label></div>';
                            },
                    ])->label("Кухня"); ?>

            <hr/>

            <?= $form->field($model, 'guest_count', [
                'options' => ['class' => 'form-group'],
                'template' => '{label}<div class="number-btn"><label class="sub disabled"><span>-</span></label>{input}<label class="add"><span>+</span></label></div>'
            ])
                ->textInput(['type' => 'number', 'value' => '1'])
                ->label("Мест"); ?>

            <hr/>

            <?php if (\yii\helpers\ArrayHelper::map($metroStation, 'id', 'name')) {
                echo $form->field($model, 'metro_station_id', ['options' => ['class' => 'form-group']])
                    ->radioList(\yii\helpers\ArrayHelper::map($metroStation, 'id', 'name'), [
                            'item' => function ($index, $label, $name, $checked, $value) {
                                return '<div class="radio"><label>' . Html::radio($name, $checked, ['value' => $value, 'class' => 'radio-btn']) . '<span>' . $label . '</span></label></div>';
                            }
                    ])->label("Метро");
            } ?>

        </div>
        <div class="modal-footer filter-btns">
            <div class="button-find" style="vertical-align: top; align-self: center;">
                <?= Html::submitButton($buttonSearchText, [
                    'class' => 'mdc-button mdc-button--unelevated',
                    'id' => 'btnResult',
                    'style' => 'width: 100%; display:flex; justify-content:center;'
                ]) ?>

                <div id="btnPreloader" class="preloader-wrapper small" style="display: none">
                    <div class="spinner-layer spinner-white-only">
                        <div class="circle-clipper left">
                            <div class="circle"></div>
                        </div><div class="gap-patch">
                            <div class="circle"></div>
                        </div><div class="circle-clipper right">
                            <div class="circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
