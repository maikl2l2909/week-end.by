<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\MenuPortion */

$this->title = $model->name;
/*$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu Portions'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
    'menu_section_id' => Yii::$app->request->get('menu_section_id'),
    'menu_item_id' => Yii::$app->request->get('menu_item_id')
    ]];
$this->params['breadcrumbs'][] = $this->title;*/
?>
<div class="menu-portion-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('frontend','Update'), ['update',
                'place_id' => Yii::$app->request->get('place_id'),
                'menu_id' => Yii::$app->request->get('menu_id'),
                'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                'menu_portion_id' => $model->id],
            ['class' => 'btn btn-primary']) ?>

        <?= Html::a(Yii::t('frontend','Delete'), ['delete',
                'place_id' => Yii::$app->request->get('place_id'),
                'menu_id' => Yii::$app->request->get('menu_id'),
                'menu_section_id' => Yii::$app->request->get('menu_section_id'),
                'menu_item_id' => Yii::$app->request->get('menu_item_id'),
                'menu_portion_id' => $model->id],
            [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'menu_item_id',
            'unit',
            'created_at:datetime',
            'updated_at:datetime',
            //'created_by',
            //'updated_by',
        ],
    ]) ?>

</div>
