<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\DiscoutStatistic */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Discout Statistic',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Discout Statistics'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="discout-statistic-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
