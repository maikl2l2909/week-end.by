<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\MenuPortion */

$this->title = Yii::t('backend', 'Menu Portions');
$this->params['breadcrumbs'][] = ['label' => 'Menu Portions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-portion-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
