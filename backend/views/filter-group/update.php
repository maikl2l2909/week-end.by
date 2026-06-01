<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FilterGroup */

$this->title = 'Изменить группу';
$this->params['breadcrumbs'][] = ['label' => 'Группы фильтрации', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновить';
?>
<div class="filter-group-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
