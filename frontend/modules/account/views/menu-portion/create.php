<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\MenuPortion */

$this->title = Yii::t('frontend', 'Menu Portions');
$this->params['breadcrumbs'][] = ['label' => 'Menu Portions', 'url' => ['index',
        'place_id' => Yii::$app->request->get('place_id'),
        'menu_id' => Yii::$app->request->get('menu_id'),
        'menu_section_id' => Yii::$app->request->get('menu_section_id'),
        'menu_item_id' => Yii::$app->request->get('menu_item_id')
    ]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-portion-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
