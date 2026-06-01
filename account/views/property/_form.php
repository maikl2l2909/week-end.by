<?php

use account\assets\YandexMapsAsset;
use common\models\Amenity;
use common\models\Business;
use common\models\BusinessPhone;
use common\models\CityDistrict;
use common\models\Neighbourhood;
use common\models\MetroStation;
use common\models\Street;
use rmrevin\yii\fontawesome\FAS;
use trntv\filekit\widget\Upload;
use yii\bootstrap\ActiveForm;
use account\assets\BootstrapSelectAsset;
use wbraganca\dynamicform\DynamicFormWidget;
use account\assets\ChosenAsset;

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\JsExpression;
use yii\widgets\Pjax;

/**
 * @var $this \yii\web\View
 * @var $city_id integer
 * @var $model common\models\Property
 * @var $form yii\widgets\ActiveForm
 * @var $ad \common\models\Business
 * @var $cities \common\models\City[]
 * @var $businessPhones BusinessPhone[]
*/

YandexMapsAsset::register($this);
BootstrapSelectAsset::register($this);
ChosenAsset::register($this);
\wbraganca\dynamicform\DynamicFormAsset::register($this);

$this->registerCss('
    .form-control {
        background-color: white;
    }
    .form-control:hover {
        background-color: white;
    }
    .house_number, .field-property-street_id {
        padding-left: 0;
        padding-right: 0;
    }
');

$this->registerJsVar('textJsLat', $textJSLat);
$this->registerJsVar('textJsLng', $textJSLng);

$this->registerJs("
    $( document ).ready(function() {
        $('.selectpicker').selectpicker('setStyle', 'btn-light btn-default', 'remove');
    });
    $(document).on('pjax:complete', function() {
        $('.selectpicker').selectpicker();
        $('.ad_subway_station_ids').chosen({
            placeholder_text_multiple: 'Выберите станции метро...'
        });
    });
    $('#business-city_id').on( 'change', function () {
        $.pjax.reload({
            url: 'create',
            data: {
                category_id: " . \common\models\Business::CATEGORY_PROPERTY . ",
                city_id: $(this).val(),
            },
            method: 'get',
            container: '#pjax_form',
            timeout: false,
            replace : false,        
        });
    });
");

$amenityName = Amenity::find()
    ->select(['name', 'id'])
    ->where(['category_id' => Business::CATEGORY_PROPERTY])
    ->indexBy('id')
    ->column();

$amenityLabel = Amenity::find()
    ->select(['label', 'id'])
    ->where(['category_id' => Business::CATEGORY_PROPERTY])
    ->indexBy('id')
    ->column();

if ($model->isNewRecord) {
    $streets = Street::getAllByCityId($city_id);
    $cityDistricts = CityDistrict::getAllByCityId($city_id);
    $neighbourhoods = Neighbourhood::getAllByCityId($city_id);
    $metroStations = MetroStation::getAllByCityId($city_id);
} else {
    $streets = Street::getAllByCityId($ad->city_id);
    $cityDistricts = CityDistrict::getAllByCityId($ad->city_id);
    $neighbourhoods = Neighbourhood::getAllByCityId($ad->city_id);
    $metroStations = MetroStation::getAllByCityId($ad->city_id);
}

foreach ($amenityLabel as $key => $value) {
    if ($amenityLabel[$key] == '') {
        $amenityLabel[$key] = $amenityName[$key];
    }
}
?>
<style>
    div.h4 {
        margin: 0;
        padding-bottom: 24px;
    }
    label {
        font-size: 14px;
        line-height: 1.4;
        font-weight: 400;
        margin: 0;
        padding: 12px 0;
    }
    .btn-default {
        border: none;
    }
    .upload-kit .upload-kit-input, .upload-kit .upload-kit-item {
        border-radius: 2px;
    }
    .upload-kit .upload-kit-item.image > img {
        border-radius: 2px;
    }
    .field-property-street_id > .form-control{
        border: 1px solid #ced4da;
    }
</style>

<?php $form = ActiveForm::begin([
    'id' => 'dynamic-form',
]); ?>
<div class="card">
    <div class="card-body">
        <?php echo $form->errorSummary($model) ?>

        <div class="mdc-layout-grid__inner" style="margin-bottom: 46px">
            <?php /*Местонахождение*/?>
            <div class="mdc-layout-grid__cell">
                <div class="h4">Местонахождение</div>

                <?php if ($model->isNewRecord) {
                    echo $form->field($ad, 'city_id')
                        ->dropDownList(ArrayHelper::map($cities,'id','name'), ['prompt' => 'Выберите город']);
                } ?>

                <?php Pjax::begin(['timeout' => 10000, 'id' => 'pjax_form']); ?>

                <?= $form->field($model, 'city_district_id')
                    ->dropDownList($cityDistricts, ['prompt'=>'-'])->label('Административный район'); ?>

                <?= $form->field($model, 'neighbourhood_id')
                    ->dropDownList($neighbourhoods, ['prompt'=>'-'])->label('Микрорайон'); ?>

                <?= $form->field($ad, 'ad_subway_station_ids')->dropDownList($metroStations ?? [], [
                    'class' => 'ad_subway_station_ids form-control', // класс не удалять, на него прикручивается chosen js
                    'multiple' => true,
                ])->label('Станция метро'); ?>

                <?= $form->field($model, 'street_id')->dropDownList($streets, [
                    'class' => 'selectpicker form-control',
                    'data-live-search' => 'true',
                    'data-style-base' => 'form-control',
                    'data-none-results-text' => 'Если нет такой улицы напишите нам',
                    'prompt' => '-',
                ])->label('Улица'); ?>

                <?php Pjax::end(); ?>

                <?= $form->field($model, 'house_number')->textInput()?>

            </div>

            <div class="mdc-layout-grid__cell">
                <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>

                <br>

                <?php echo Html::textInput('address', null, ['class' => 'form-control', 'id' => 'address', 'placeholder' => 'Минск, Ленина 20']) ?>

                <p></p>

                <?= Html::button('Найти на карте', ['class' => 'btn btn-default', 'id' => 'button_search_place']) ?>

                <p></p>

                <?= $form->field($model, 'lat')->hiddenInput(['id' => 'place-lat'])->label(false); ?>

                <?= $form->field($model, 'lng')->hiddenInput(['id' => 'place-lng'])->label(false); ?>

                <!-- КАРТА -->
                <div class="map">
                    <div class="card">
                        <div class="card-content">
                            <div id="yandex-map" style="width: 100%; height: 540px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <?php /*Контактные данные*/?>
            <div class="mdc-layout-grid__cell">
                <div class="h4">Контактные данные</div>

                <?= $form->field($model, 'owner_name')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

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
            </div>

            <?php /*Информация о жилье*/?>
            <div class="mdc-layout-grid__cell">
                <div class="h4">Информация о жилье</div>
                <?php echo $form->field($model, 'rooms')->dropDownList([
                    100 => 'Студия',
                    1 => '1', 2 => '2', 3 => '3', 4 => '4',
                    5 => '5', 6 => '6', 7 => '7', 8 => '8',
                    9 => '9', 10 => '10+',
                ], [
                    'prompt' => '',
                    'disabled' => !$model->isNewRecord,
                ]); ?>

                <?= $form->field($model, 'guests')->textInput() ?>

                <?= $form->field($model, 'price')->textInput()->label('Цена за сутки') ?>

                <div class="clearfix"></div>

                <?= $form->field($model, 'description')->textarea(['rows' => 12]) ?>

                <?php if($model->isNewRecord) {
                    echo $form->field($model, 'other_properties_status')->checkbox(['checked ' => 'checked'])->label('Показывать другие Ваши квартиры? ' . Html::a('пример', '#', ['data-toggle' => "modal", 'data-target' => "#lightbox"]));
                } else {
                    echo $form->field($model, 'other_properties_status')->checkbox()->label('Показывать другие ваши квартиры? ' . Html::a('пример', '#', ['data-toggle' => "modal", 'data-target' => "#lightbox"]));
                } ?>

                <div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
                        <div class="modal-content">
                            <div class="modal-body">
                                <img src="/img/other-properties.png" alt="" />
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($amenityLabel)) {
                    echo $form->field($model->business ?? new Business, 'amenityArray')->checkboxList($amenityLabel)->label(Yii::t('backend', 'Amenities'));
                } ?>

                <?php  echo $form->field($model, 'hourly_rent')->checkbox(); ?>
            </div>

            <?php /*Видео*/?>
            <div class="mdc-layout-grid__cell">

                <?= $form->field($modelVideo, 'link')->textInput(['placeholder' => 'Например: https://www.youtube.com/watch?v=XQYNUwYHV1d']); ?>
                <div class="clearfix"></div>
                <div class="col-lg-12"><a onclick="$('#exampleImgId').toggle(400)" style="cursor: pointer" class="example-youtube">Пример (показать/скрыть)</a></div>
                <img class="col-lg-6 col-sm-12" id="exampleImgId" src="/img/example-video.png" style="display: none;" alt="Пример объявления">
            </div>
        </div>
    </div>
    <div class="card-footer">
        <?php echo Html::submitButton(
            $model->isNewRecord ? FAS::icon('save') . ' ' . Yii::t('account', 'Create')
                : FAS::icon('save').' '. Yii::t('account', 'Save Changes'),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
