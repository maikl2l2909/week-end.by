<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
use common\models\City;
use common\models\FilterGroup;
use backend\assets\GroupSelect;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */
/* @var $form yii\bootstrap\ActiveForm */

GroupSelect::register($this);
$cityFieldData = ArrayHelper::map(City::find()->all(), 'id', 'name');
$groupFieldData = (null !== $model->group_id) ? ArrayHelper::map(FilterGroup::findAll(['category_id' => $model->category_id]), 'id', 'name') : [];

// Заполняет виртуальные поля cuisine_id и т. п. данными
// из строки поля query_params (cuisine_id=4&metro_station_id=4).
if (null !== $model->query_params) {
    parse_str($model->query_params, $queryParams);
    
    foreach ($queryParams as $name => $value) {
        $model->{$name} = $value;
    }
}

$districtData = (null !== $model->cityDistrictsAndNeighbourhoods) ? $model->getDistrictList($model->city_id) : [];
?>

<div class="filter-links-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>
    
    <?php echo $form->field($model, 'category_id')->dropDownList($model->getCategoryList(), ['prompt' => 'Выберите категорию...']) ?>

    <?php echo $form->field($model, 'city_id')->dropDownList($cityFieldData, ['prompt' => 'Выберите город...']) ?>

    <div id="select-group-list" style="display: none;">
        <?php echo $form->field($model, 'group_id')->dropDownList($groupFieldData, ['prompt' => 'Выберите группу...']) ?>
    </div>
    
    <?php echo $form->field($model, 'link_text')->textInput(['maxlength' => true]) ?>

    <?php // echo $form->field($model, 'query_params')->textInput(['maxlength' => true]) ?>
    
    <div id="place-query-params" class="form-inline query-params-builder" style="display: none;">
        <?= $form->field($model, 'business_type_id')->dropDownList($model->getPlaceTypeList(), ['prompt' => ''])->label('Тип заведения'); ?>
        <?= $form->field($model, '[q]name')->textInput(['maxlength' => true])->label('Название'); ?>
        <?= $form->field($model, '[q]cuisine_id')->dropDownList($model->getCuisineList(), ['prompt' => ''])->label('Тип кухни'); ?>
        <?= $form->field($model, '[q]amenity_id')->dropDownList($model->getAmenityList(), ['prompt' => ''])->label('Услуга'); ?>
        <?= $form->field($model, '[q]guest_count')->textInput(['maxlength' => true])->label('Количество мест'); ?>
        <?= $form->field($model, '[q]current_open')->dropDownList(['true' => 'Да', 'false' => 'Нет'], ['prompt' => ''])->label('Открыты в данный момент'); ?>
        <?= $form->field($model, '[q]out_of_city')->dropDownList([1 => 'Да', 0 => 'Нет'], ['prompt' => ''])->label('За городом'); ?>
    </div>

    <div id="metro_station_id-query-param" class="form-inline query-params-builder" style="display: none;">
        <?= $form->field($model, '[q]metro_station_id')->dropDownList($model->getMetroStationList(), ['prompt' => ''])->label('Станция метро'); ?>
    </div>

    <div style="display: flex;">
        <div id="guests-query-param" class="form-inline query-params-builder" style="display: none;">
            <?= $form->field($model, '[q]guests')->textInput(['maxlength' => true])->label('Гостей'); ?>
        </div>
        <div id="rooms-query-param" class="form-inline query-params-builder" style="display: none;">
            <?= $form->field($model, '[q]rooms')->textInput(['maxlength' => true])->label('Комнат'); ?>
        </div>
        <div id="cityDistrictsAndNeighbourhoods-query-param" class="form-inline query-params-builder" style="display: none;">
            <?= $form->field($model, '[q]cityDistrictsAndNeighbourhoods')->dropDownList($districtData, ['prompt' => ''])->label('Район'); ?>
        </div>
    </div>
    
    <?php echo $form->field($model, 'alias')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'status')->checkbox() ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
    
</div>
