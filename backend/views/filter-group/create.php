<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\FilterGroup */

$this->title = 'Создать группу';
$this->params['breadcrumbs'][] = ['label' => 'Группы фильтрации', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-group-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
