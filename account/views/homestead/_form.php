<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use frontend\assets\PhoneAsset;
use frontend\assets\YandexMapsAsset;
use wbraganca\dynamicform\DynamicFormWidget;
use common\models\BusinessPhone;

PhoneAsset::register($this);
YandexMapsAsset::register($this);

if($model->lat > 0 && $model->lng > 0) {
    $textJSLat = $model->lat;
    $textJSLng = $model->lng;
} else {
    $textJSLat = 53.9045397;
    $textJSLng = 27.5615244;
}

$this->registerJsVar('textJsLat', $textJSLat);
$this->registerJsVar('textJsLng', $textJSLng);

/* @var $this yii\web\View */
/* @var $model common\models\Homestead */
/* @var $form yii\widgets\ActiveForm */

$phones = \common\models\BusinessPhone::find()->select(['phone', 'id'])
    ->where(['business_id' => $ad->id])
    ->indexBy('id')
    ->column();
?>

<div class="homestead-form">

    <?php $form = ActiveForm::begin([
        'id' => 'dynamic-form',
    ]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($ad, 'city_id')->dropDownList(\yii\helpers\ArrayHelper::map($cities, 'id', 'name'), ['prompt'=>'Выберите город']); ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?php /* ----------- телефоны ----------------------------------------------*/ ?>
    <div>
        <label>Телефоны</label>
        <div>
            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.dynamic-container-items', // required: css class selector
                'widgetItem' => '.dynamic-item', // required: css class
                'limit' => 4, // the maximum times, an element can be cloned (default 999)
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-item', // css class
                'deleteButton' => '.remove-item', // css class
                'model' => $businessPhones[0],
                'formId' => 'dynamic-form',
                'formFields' => [
                    'phone',
                ],
            ]); ?>

            <div class="dynamic-container-items"><!-- widgetContainer -->
                <?php foreach ($businessPhones as $i => $businessPhone): ?>
                    <div class="dynamic-item"><!-- widgetBody -->
                        <div>
                            <?php
                            // necessary for update action.
                            if (! $businessPhone->isNewRecord) {
                                echo Html::activeHiddenInput($businessPhone, "[{$i}]id");
                            }
                            ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($businessPhone, "[{$i}]phone")->textInput(['maxlength' => true, 'placeholder' => 'номер'])->label(false) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($businessPhone, "[{$i}]type")->dropDownList([
                                        BusinessPhone::PHONE => 'телефон',
                                        BusinessPhone::VIBER => 'viber',
                                        BusinessPhone::WHATSAPP => 'whatsapp',
                                    ])->label(false); ?>
                                </div>
                            </div><!-- .row -->
                        </div>
                        <div>
                            <div style="display: flex;">
                                <button type="button" class="add-item btn btn-success btn-xs">Добавить<i class="glyphicon glyphicon-plus"></i></button>
                                <button type="button" class="remove-item btn btn-danger btn-xs">Удалить<i class="glyphicon glyphicon-minus"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php DynamicFormWidget::end(); ?>
        </div>
    </div>
    <?php /* ----------- конец блока телефоны ----------------------------------------------*/ ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'guests')->textInput() ?>

    <?= $form->field($model, 'price_per_guest')->textInput() ?>

    <?= $form->field($model, 'price_per_house')->textInput() ?>

    <div class="form-group field-homestead-location">

        <?php Html::beginForm(); ?>
        <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>
        <br>
        <?= Html::input('text', 'address', '', [ 'class' => 'form-control','id' => 'address', 'placeholder' => 'Минск, Ленина 20']) ?>
        <p></p>
        <?= Html::button('Найти на карте', ['class' => 'btn btn-success', 'id' => 'button_search_place']) ?>
        <p></p>
        <?php Html::endForm(); ?>

    </div>

    <?= $form->field($model, 'lat')->textInput(['id' => 'place-lat']) ?>

    <?= $form->field($model, 'lng')->textInput(['id' => 'place-lng']) ?>

    <!-- КАРТА -->
    <div class="map">
        <div class="card">
            <div class="card-content">
                <div id="yandex-map" style="width: 100%; height: 400px;"></div>
            </div>
        </div>
    </div>

    <?= $form->field($modelVideo, 'link')->textInput(['placeholder' => 'Например: https://www.youtube.com/watch?v=XQYNUwYHV1d'] ); ?>

    <div class="col-lg-12" ><a onclick="$('#exampleImgId').toggle(400)" style="cursor: pointer" class="example-youtube">Пример (показать/скрыть)</a></div>
    <img class="col-lg-6 col-sm-12" id="exampleImgId" src="/img/example-video.png" style="display: none;" alt="Пример объявления">
    <div class="clearfix"></div>
    <br>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('frontend', 'Add') : Yii::t('frontend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
