<?php

use common\models\City;
use common\models\CityDistrict;
use common\models\Neighbourhood;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use account\assets\YandexMapsAsset;
use account\assets\ChosenAsset;
use common\models\Street;
use common\models\MetroStation;
use account\assets\BootstrapSelectAsset;
use wbraganca\dynamicform\DynamicFormWidget;

/**
 * @var $this \yii\web\View
 * @var $cities City[]
 * @var $cityDistricts CityDistrict[]
 * @var $neighbourhoods Neighbourhood[]
 * @var $streets Street[]
 * @var $ad \common\models\Business
 * @var $city_id integer
 * @var $businessPhones \common\models\BusinessPhone[]
 */

BootstrapSelectAsset::register($this);
YandexMapsAsset::register($this);
ChosenAsset::register($this);
\wbraganca\dynamicform\DynamicFormAsset::register($this);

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
                category_id: " . \common\models\Business::CATEGORY_LONG_TERM_RENTAL . ",
                city_id: $(this).val(),
            },
            method: 'get',
            container: '#pjax_form',
            timeout: false,
            replace : false,        
        });
    });
");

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
?>

<?php $form = ActiveForm::begin(['id' => 'dynamic-form']) ?>
    <div class="card">
        <div class="card-body">
            <?php echo $form->errorSummary($model) ?>

            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell">
                    <?php echo $form->field($ad, 'city_id')->dropDownList(ArrayHelper::map($cities, 'id', 'name'), ['prompt' => '']) ?>

                    <?php \yii\widgets\Pjax::begin(['timeout' => 10000, 'id' => 'pjax_form']); ?>

                    <?= $form->field($model, 'city_district_id')->dropDownList($cityDistricts, ['prompt' => ''])->label('Район') ?>

                    <?= $form->field($model, 'neighbourhood_id')->dropDownList($neighbourhoods, ['prompt' => ''])->label('Микрорайон') ?>

                    <?= $form->field($ad, 'ad_subway_station_ids')->dropDownList($metroStations ?? [], [
                        'class' => 'ad_subway_station_ids form-control', // класс не удалять, на него прикручивается chosen js
                        'multiple' => true,
                    ])->label('Станция метро'); ?>

                    <?= $form->field($model, 'street_id')->dropDownList($streets, [
                        'class' => 'selectpicker form-control',
                        'data-live-search' => 'true',
                        'data-style-base' => 'form-control btn-default',
                        'data-none-results-text' => 'Если нет такой улицы напишите нам',
                        'prompt' => '-',
                    ])->label('Улица'); ?>

                    <?= $form->field($model, 'house_number')->textInput()->label('Номер дома')?>

                    <?php \yii\widgets\Pjax::end(); ?>

                    <?= $form->field($model, 'floor')->textInput()->label('Этаж')?>

                    <?= $form->field($model, 'floors_number')->textInput()->label('Всего этажей в доме')?>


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
                                    <div class="dynamic-item" style="display: flex; justify-content: space-around; width: 400px; align-items: center;"><!-- widgetBody -->
                                        <div style="width: 300px;">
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
                                                        \common\models\BusinessPhone::PHONE => 'телефон',
                                                        \common\models\BusinessPhone::VIBER => 'viber',
                                                        \common\models\BusinessPhone::WHATSAPP => 'whatsapp',
                                                    ], ['prompt' => 'Выберите тип'])->label(false); ?>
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

                <div class="mdc-layout-grid__cell">
                    <?php echo $form->field($model, 'rooms') ?>

                    <?php echo $form->field($model, 'room_area')
                        ->label(Yii::t('account', 'Room Area') . ', '
                            . Yii::t('account', 'm²')) ?>

                    <?php echo $form->field($model, 'description')->textarea() ?>

                    <?php echo $form->field($model, 'advance_payment_period')
                        ->label(Yii::t('account', 'Advance Payment Period') . ', '
                            . Yii::t('account', 'mo.')) ?>

                    <?php echo $form->field($model, 'price', [
                        'inputTemplate' => '<div class="input-group">{input}
                                                <div class="input-group-append">
                                                    <span class="input-group-text">руб. в месяц</span>
                                                </div>
                                            </div>'
                    ])->label(Yii::t('account', 'Fee')) ?>
                </div>

                <div class="mdc-layout-grid__cell">
                    <?= $form->field($model, 'lat')->hiddenInput(['id' => 'place-lat'])->label(false); ?>

                    <?= $form->field($model, 'lng')->hiddenInput(['id' => 'place-lng'])->label(false); ?>

                    <div class="property-form">
                        <?php Html::beginForm(); ?>

                        <?= Html::label('Метка на карте', null, ['title' => 'Введите город, улицу или место'] ) ?>

                        <br>
                        <div class="input-group mb-3">
                        <?php echo Html::textInput('address', null, ['class' => 'form-control', 'id' => 'address', 'placeholder' => 'Минск, Ленина 20']) ?>

                        <p></p>
                            <div class="input-group-append">
                                <?= Html::button('Найти на карте', ['class' => 'btn btn-default', 'id' => 'button_search_place']) ?>
                            </div>
                        </div>

                        <?php Html::endForm(); ?>
                    </div>

                    <!-- КАРТА -->
                    <div class="map">
                        <div class="card">
                            <div class="card-content">
                                <div id="yandex-map" style="width: 100%; height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <?php echo Html::submitButton(
                $model->isNewRecord ? FAS::icon('save').' '.Yii::t('account', 'Create'):FAS::icon('save').' '. Yii::t('account', 'Save Changes'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>

