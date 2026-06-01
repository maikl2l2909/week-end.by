<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $this yii\web\View */
/* @var $model common\models\MenuSection */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu Sections'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-section-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => $model->id], [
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
            'menu_id',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
        ],
    ]) ?>

    <h1><?= Yii::t('frontend', 'Menu Items') ?></h1>
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'options' => [
            'class' => 'grid-view table-responsive'
        ],
        'columns' => [
            'id',
            'name',
            'menu_section_id',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu-item/view',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu-item/update',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu-item/delete', 'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => $model->id]);
                    }
                }
            ],
        ],
    ]); ?>

    <hr/>
    <h4><?= Yii::t('frontend', 'Add a new menu item:') ?></h4>
    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
    <?= $form->field($model, 'menu_id')->hiddenInput(['value' => $model->menu_id])->label(false) ?>
    <?= $form->field($model, 'name')->hiddenInput(['maxlength' => true])->label(false) ?>

    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.container-items', // required: css class selector
        'widgetItem' => '.item', // required: css class
        'limit' => 10, // the maximum times, an element can be cloned (default 999)
        'min' => 1, // 0 or 1 (default 1)
        'insertButton' => '.add-item', // css class
        'deleteButton' => '.remove-item', // css class
        'model' => $modelsMenuItem[0],
        'formId' => 'dynamic-form',
        'formFields' => [
            'menu_section_id',
            'name',
            'description',
            'price',
            //'photo_base_url',
            //'photo_path',
            'photo'
        ],
        'class' => 'form-inline',
    ]); ?>

    <div class="container-items row" style="margin: 0; padding-bottom: 10px;"><!-- widgetContainer -->
        <?php foreach ($modelsMenuItem as $i => $modelMenuItem): ?>
            <div class="item col-sm-9" style="border: 1px #8c8c8c solid; padding: 10px; margin-bottom: 10px;"><!-- widgetBody -->
                <?php
                // necessary for update action.
                if (! $modelMenuItem->isNewRecord) {
                    echo Html::activeHiddenInput($modelMenuItem, "[{$i}]id");
                }
                ?>
                <!--div class="row">
                    <div class="col-sm-12" style="text-align: right;">
                        <button type="button" class="remove-item btn btn-danger btn-md"><i class="glyphicon glyphicon-trash"></i></button>
                        <button type="button" class="add-item btn btn-success btn-md"><i class="glyphicon glyphicon-plus"></i></button>
                    </div>
                </div-->
                <div class="row">
                    <div class="col-sm-8">
                        <?= $form->field($modelMenuItem, "[{$i}]menu_section_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                        <div class="row">
                            <div class="col-sm-4" style="font-weight: bold;">
                                <?= Yii::t('frontend', 'Name of menu item') ?>
                            </div>
                            <div class="col-sm-8">
                                <?= $form->field($modelMenuItem, "[{$i}]name")->textInput(['maxlength' => true])->label(false) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4" style="font-weight: bold;">
                                <?= Yii::t('frontend', 'Description of menu item') ?>
                            </div>
                            <div class="col-sm-8">
                                <?= $form->field($modelMenuItem, "[{$i}]description")->textarea()->label(false) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4" style="font-weight: bold;">
                                <?= Yii::t('frontend', 'Price') ?>
                            </div>
                            <div class="col-sm-8">
                                <?= $form->field($modelMenuItem, "[{$i}]price")->textInput()->label(false) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <?= $form->field($modelMenuItem, "[{$i}]photo")->widget(
                            \trntv\filekit\widget\Upload::className(),
                            [
                                'url' => ['file-storage/upload'],
                                'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
                                'maxFileSize' => 5000000, // 5 MiB
                                'maxNumberOfFiles' => 1
                            ])->label(Yii::t('frontend', 'Photo')); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php DynamicFormWidget::end(); ?>
    <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-success']) ?>
    <?php ActiveForm::end(); ?>
</div>
