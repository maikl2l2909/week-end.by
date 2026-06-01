<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\MenuPortion */

$this->title = 'Update Menu Portion: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend','Menu Portions'), 'url' => ['index',
        'place_id' => Yii::$app->request->get('place_id'),
        'menu_id' => Yii::$app->request->get('menu_id'),
        'menu_section_id' => Yii::$app->request->get('menu_section_id'),
        'menu_item_id' => Yii::$app->request->get('menu_item_id')
    ]];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view',
        'place_id' => Yii::$app->request->get('place_id'),
        'menu_id' => Yii::$app->request->get('menu_id'),
        'menu_section_id' => Yii::$app->request->get('menu_section_id'),
        'menu_item_id' => Yii::$app->request->get('menu_item_id'),
        'menu_portion_id' => $model->id
    ]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="menu-portion-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
