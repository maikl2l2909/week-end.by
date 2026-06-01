<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\MenuSection */

$this->title = Yii::t('backend', 'Create Menu Section');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Menu Sections'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-section-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelsMenuItem' => $modelsMenuItem,
    ]) ?>

</div>
