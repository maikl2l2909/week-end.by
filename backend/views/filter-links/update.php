<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */

$this->title = 'Update Filter Links: ' . ' ' . $model->link_text;
$this->params['breadcrumbs'][] = ['label' => 'Filter Links', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="filter-links-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
