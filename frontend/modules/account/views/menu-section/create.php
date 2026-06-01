<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\MenuSection */

$this->title = Yii::t('frontend', 'Create Menu Section');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu Sections'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
    'menu_id' => Yii::$app->request->get('menu_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-section-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelsMenuItem' => $modelsMenuItem,
    ]) ?>

</div>
