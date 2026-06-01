<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $this yii\web\View */
/* @var $model common\models\Menu */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
$menu_id = $model->id;
?>
<div class="menu-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'place_id' => $place_id, 'menu_id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'place_id' => $place_id, 'menu_id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('frontend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'place.name',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
        ],
    ]) ?>

    <h1><?= Yii::t('frontend', 'Menu Sections') ?></h1>
    <hr/>
    <h4><?= Yii::t('frontend', 'Add a new menu section:') ?></h4>
    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
    <?= $form->field($model, 'name')->hiddenInput(['value' => $model->name, 'maxlength' => true])->label(false) ?>
    <?= $form->field($model, 'place_id')->hiddenInput(['value' => $model->place_id])->label(false) ?>

    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.container-items', // required: css class selector
        'widgetItem' => '.item', // required: css class
        'limit' => 10, // the maximum times, an element can be cloned (default 999)
        'min' => 1, // 0 or 1 (default 1)
        'insertButton' => '.add-item', // css class
        'deleteButton' => '.remove-item', // css class
        'model' => $modelsMenuSection[0],
        'formId' => 'dynamic-form',
        'formFields' => [
            'menu_id',
            'name',
        ],
        'class' => 'form-inline',
    ]); ?>

    <div class="container-items form-inline"><!-- widgetContainer -->
        <?php foreach ($modelsMenuSection as $i => $modelMenuSection): ?>
            <div class="item"><!-- widgetBody -->
                <?php
                // necessary for update action.
                if (! $modelMenuSection->isNewRecord) {
                    echo Html::activeHiddenInput($modelMenuSection, "[{$i}]id");
                }
                ?>
                <?= $form->field($modelMenuSection, "[{$i}]menu_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                <?= $form->field($modelMenuSection, "[{$i}]name")->textInput(['maxlength' => true]) ?>
                <button type="button" class="remove-item btn btn-danger btn-md" style="vertical-align: top;"><i class="glyphicon glyphicon-trash"></i></button>
                <button type="button" class="add-item btn btn-success btn-md" style="vertical-align: top;"><i class="glyphicon glyphicon-plus"></i></button>
            </div>
        <?php endforeach; ?>
    </div>
    <?php DynamicFormWidget::end(); ?>
    <?= Html::submitButton(Yii::t('frontend', 'Save'), ['place_id' => $place_id, 'menu_id' => $model->id, 'class' => 'btn btn-success']) ?>
    <?php ActiveForm::end(); ?>
    <hr/>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'options' => [
            'class' => 'grid-view table-responsive'
        ],
        'columns' => [
            'id',
            'name',
            'menu_id',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu-section/view', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu-section/update', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu-section/delete', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id]);
                    }
                }
            ],
        ],
    ]); ?>

</div>
