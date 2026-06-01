<?php

use backend\assets\ChosenAsset;
use backend\assets\RotatePhotoButtonAsset;
use common\models\Business;
use common\models\BusinessPhone;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use trntv\filekit\widget\Upload;
use yii\web\JsExpression;
use yii\bootstrap\ActiveForm;
use yii\widgets\Pjax;
use backend\assets\BootstrapSelectAsset;
use common\models\MetroStation;
use backend\assets\YandexMapsAsset;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */
/* @var $modelBusiness Business */
/* @var $form yii\bootstrap\ActiveForm */

BootstrapSelectAsset::register($this);
YandexMapsAsset::register($this);
ChosenAsset::register($this);
RotatePhotoButtonAsset::register($this);

$this->registerJsVar('textJsLat', $textJSLat);
$this->registerJsVar('textJsLng', $textJSLng);

$this->registerJs(<<<JS
    $(document).on('pjax:complete', function() {
        $('.selectpicker').selectpicker('toggle');
        $('.ad_subway_station_ids').chosen({
            placeholder_text_multiple: 'Выберите станции метро...'
        });
    });
    $('#business-city_id').on( 'change', function () {
        $.pjax.reload({
            url: '/long-term-rental/create',
            data: {
                city_id: $(this).val(),
            },
            method: 'post',
            container: '#pjax_form',
            timeout: false,
            replace : false,        
        });
    });
JS
); ?>

<?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>

<div class="mdc-layout-grid__inner">

    <?= $form->errorSummary($model); ?>

    <div class="mdc-layout-grid__cell">
        <?= $form->field($modelBusiness, 'status')->checkbox() ?>
    </div>

    <div class="mdc-layout-grid__cell">
        <?= $form->field($model, 'rooms')->dropDownList([
            100 => 'Студия',
            1 => '1', 2 => '2', 3 => '3', 4 => '4',
            5 => '5', 6 => '6', 7 => '7', 8 => '8',
            9 => '9', 10 => '10+',
        ], ['prompt' => '']); ?>
    </div>

</div>

<?= $form->field($model, 'price')->textInput(); ?>

<?= $form->field($modelBusiness, 'city_id')
    ->dropDownList(ArrayHelper::map($cities,'id','name'), ['prompt' => 'Выберите город']); ?>

<?php Pjax::begin(['timeout' => 10000, 'id' => 'pjax_form']); ?>

<?php echo $form->field($model, 'city_district_id')->dropDownList($cityDistricts, ['prompt'=>'-']); ?>

<?= $form->field($model, 'neighbourhood_id')->dropDownList($cityNeighbourhoods, ['prompt'=>'-']); ?>

<?= $form->field($model, 'street_id')->dropDownList($streetsData, [
    'class' => 'selectpicker form-control',
    'data-live-search' => 'true',
    'data-style-base' => 'form-control',
    'data-none-results-text' => 'Если нет такой улицы напишите нам',
    'prompt' => '-',
])->label('Улица'); ?>

<?= $form->field($modelBusiness, 'ad_subway_station_ids')->dropDownList($metroStations ?? [], [
        'class' => 'ad_subway_station_ids form-control', // класс не удалять, на него прикручивается chosen js
        'multiple' => true,
    ])->label('Станция метро'); ?>

<?php Pjax::end(); ?>

<?= $form->field($model, 'house_number')->textInput()?>

<?= $form->field($modelBusiness, 'client_id')->textInput(); ?>

<?= $form->field($model, 'advance_payment_period')->textInput(); ?>

<?= $form->field($model, 'room_area')->textInput(); ?>

<?= $form->field($model, 'description')->textarea(); ?>

<?= $form->field($model, 'floor')->textInput()->label('Этаж')?>

<?= $form->field($model, 'floors_number')->textInput()->label('Всего этажей в доме')?>

<div class="place-form">

    <?php Html::beginForm(); ?>
    <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>
    <br>
    <?= Html::input('text', 'address', '', [ 'class' => 'form-control','id' => 'address', 'placeholder' => 'Минск, Кинотеатр Мир']) ?>
    <p></p>
    <?= Html::button('Найти на карте', ['class' => 'btn btn-success', 'id' => 'button_search_place']) ?>
    <p></p>
    <?php Html::endForm(); ?>

</div>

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
                <div class="dynamic-item" style="display: flex; align-items: center;"><!-- widgetBody -->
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
                                    BusinessPhone::PHONE => 'Телефон',
                                    BusinessPhone::VIBER => 'Viber',
                                    BusinessPhone::WHATSAPP => 'Whatsapp',
                                ], ['prompt' => 'Выберите тип'])->label(false); ?>
                            </div>
                        </div><!-- .row -->
                    </div>
                    <div>
                        <div style="display: flex;">
                            <button type="button" class="add-item btn btn-success btn-xs">Добавить <i class="glyphicon glyphicon-plus"></i></button>
                            <button type="button" class="remove-item btn btn-danger btn-xs">Удалить <i class="glyphicon glyphicon-minus"></i></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php DynamicFormWidget::end(); ?>
    </div>
</div>
<?php /* ----------- конец блока телефоны ----------------------------------------------*/ ?>

<div class="col-md-3">
    <?= $form->field($model, 'lat')->textInput(['id' => 'place-lat']); ?>
</div>

<div class="col-md-3">
    <?= $form->field($model, 'lng')->textInput(['id' => 'place-lng']); ?>
</div>


<!-- КАРТА -->
<div class="row">
    <div class="col-md-12 map">
        <div class="card">
            <div class="card-content">
                <!-- КАРТА -->
                <div class="row">
                    <div class="col-md-12 map">
                        <div class="card">
                            <div class="card-content">
                                <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $form->field($modelBusiness, 'photos')
    ->widget(Upload::class,
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ]); ?>

<div class="form-group col-lg-12 col-md-12 col-xs-12 col-sm-12">
    <?= Html::submitButton(Yii::t('backend', $model->isNewRecord ? 'Create' : 'Update'), [
        'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
    ]) ?>
</div>

<?php ActiveForm::end(); ?>

