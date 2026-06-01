<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Amenity */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Amenity',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Amenities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="amenity-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
