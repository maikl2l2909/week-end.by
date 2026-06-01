<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Cuisine */

$this->title = Yii::t('backend', 'Create Cuisine');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Cuisines'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cuisine-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
