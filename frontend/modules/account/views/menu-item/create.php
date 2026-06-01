<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\MenuItem */

$this->title = Yii::t('frontend', 'Create Menu Item');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu Items'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
    'menu_section_id' => Yii::$app->request->get('menu_section_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-item-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelsMenuPortion' => $modelsMenuPortion,
    ]) ?>

</div>
