<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\ScaleMap */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Scale Map',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Scale Maps'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="scale-map-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
