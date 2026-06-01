<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\MenuItem */

$this->title = Yii::t('frontend', 'Update {modelClass}: ', [
    'modelClass' => 'Menu Item',
]) . $model->name;
/*$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend','Menu Items'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
    'menu_section_id' => Yii::$app->request->get('menu_section_id'),
]];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
    'menu_section_id' => Yii::$app->request->get('menu_section_id'),
    'menu_item_id' => Yii::$app->request->get('menu_item_id'),
    'menu_portion_id' => $model->id
]];
$this->params['breadcrumbs'][] = Yii::t('frontend', 'Update');*/
?>
<div class="menu-item-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
