<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;

use common\models\MenuItem;
use common\models\MenuPortion;

use bupy7\dynafields\DynaFields;

/* @var $this yii\web\View */
/* @var $model common\models\MenuItem */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu Items'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
    'menu_section_id' => Yii::$app->request->get('menu_section_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-item-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => Yii::$app->request->get('menu_section_id'), 'menu_item_id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('frontend', 'Delete'), ['delete', 'place_id' => Yii::$app->request->get('place_id'), 'menu_id' => Yii::$app->request->get('menu_id'), 'menu_section_id' => Yii::$app->request->get('menu_section_id'), 'menu_item_id' => $model->id], [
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
            'menu_section_id',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
            'description',
            //'photo_base_url:url',
            //'photo_path',
        ],
    ]) ?>

    <h1><?= Yii::t('frontend', 'Menu Portions') ?></h1>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'options' => [
            'class' => 'grid-view table-responsive'
        ],
        'columns' => [
            'id',
            'name',
            'menu_item_id',
            'unit',
            'created_at:datetime',
            'updated_at:datetime',
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=>'{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::toRoute(['menu-portion/view',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                    if ($action === 'update') {
                        return Url::toRoute(['menu-portion/update',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                    if ($action === 'delete') {
                        return Url::toRoute(['menu-portion/delete',
                            'place_id' => Yii::$app->request->get('place_id'),
                            'menu_id' => Yii::$app->request->get('menu_id'),
                            'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                            'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                            'menu_portion_id' => $model->id]);
                    }
                }
            ],
        ],
    ]); ?>

    <hr/>
    <h4><?= Yii::t('frontend', 'Add a portion of the menu item:') ?></h4>
    <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
    <?= $form->field($model, 'name')->hiddenInput(['value' => $model->name, 'maxlength' => true])->label(false) ?>

    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.container-items', // required: css class selector
        'widgetItem' => '.item', // required: css class
        'limit' => 1, // the maximum times, an element can be cloned (default 999)
        'min' => 1, // 0 or 1 (default 1)
        'insertButton' => '.add-item', // css class
        'deleteButton' => '.remove-item', // css class
        'model' => $modelsMenuPortion[0],
        'formId' => 'dynamic-form',
        'formFields' => [
            'menu_item_id',
            'name',
            'price',
            'unit'
        ],
        'class' => 'form-inline',
    ]); ?>

    <div class="container-items form-inline"><!-- widgetContainer -->
        <?php foreach ($modelsMenuPortion as $i => $modelMenuPortion): ?>
            <div class="item"><!-- widgetBody -->
                <?php
                // necessary for update action.
                if (!$modelMenuPortion->isNewRecord) {
                    echo Html::activeHiddenInput($modelMenuPortion, "[{$i}]id");
                }
                ?>
                <?= $form->field($modelMenuPortion, "[{$i}]menu_item_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                <?= $form->field($modelMenuPortion, "[{$i}]name")->textInput(['maxlength' => true]) ?>
                <?= $form->field($modelMenuPortion, "[{$i}]price")->textInput(['maxlength' => true]) ?>
                <?= $form->field($modelMenuPortion, "[{$i}]unit")->textInput(['maxlength' => true]) ?>
                <!--<button type="button" class="remove-item btn btn-danger btn-md" style="vertical-align: top;"><i class="glyphicon glyphicon-trash"></i></button>
                <button type="button" class="add-item btn btn-success btn-md" style="vertical-align: top;"><i class="glyphicon glyphicon-plus"></i></button>-->
            </div>
        <?php endforeach; ?>
    </div>
    <?php DynamicFormWidget::end(); ?>
    <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-success']) ?>
    <?php ActiveForm::end(); ?>

</div>
