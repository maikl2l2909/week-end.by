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

<div class="place-search">
    <?php $form = ActiveForm::begin([
        'id' => 'PlaceSearchForm',
        'action' => [Yii::$app->controller->action->id, 'citySlug' => $slug],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <?php echo $form->field($model, 'name', [
        'options' => ['class' => 'form-group input-field'],
        'template' => '{input}<!--<label for="name">Название</label>-->',
    ])->textInput(['placeholder' => 'Название'])->label(false); ?>

    <?php echo $form->field($model, 'cuisine_id', ['options' => ['class' => 'form-group input-field'], 'template' => '{input}'])->dropDownList(\yii\helpers\ArrayHelper::map($cuisine, 'id', 'name'), ['prompt'=>'Кухня'])->label(false); ?>

    <?php echo $form->field($model, 'metro_station_id', ['options' => ['class' => 'form-group input-field'], 'template' => '{input}'])->dropDownList(\yii\helpers\ArrayHelper::map($metroStation, 'id', 'name'), ['prompt'=>'Станция метро'])->label(false); ?>

    <?php echo $form->field($model, 'guest_count', [
        'options' => ['class' => 'form-group input-field'],
        'template' => '{input}<!--<label for="guest_count">Количество мест</label>-->',
    ])->textInput(['placeholder' => "Количество мест"])->label(false); ?>

    <div class="form-group input-field blockBtn">
        <div class="form-group col-lg-9 button-find" style="vertical-align: top; align-self: center;">
            <?= Html::submitButton($buttonSearchText, [
                'class' => 'mdc-button mdc-button--unelevated',
                'id' => 'btnResult',
                'style' => 'width: 100%; display:flex; justify-content:center;'
            ]) ?>
            <?//= Html::resetButton(Yii::t('frontend', 'Reset'), ['class' => 'btn btn-default']) ?>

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

        <div class="form-group col-lg-3 button-clear" style="padding:0; align-items: center;">
            <?php echo Html::a('Сбросить',
                \yii\helpers\Url::to([$slug . '/kafe-i-restorany' .  (isset($onMapStatus) ? '-na-karte' : '')]), [
                'style' => 'height: 38px;',
                'class' => 'btn btn-default',
                'id' => 'clearSearchParams'
            ]); ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
