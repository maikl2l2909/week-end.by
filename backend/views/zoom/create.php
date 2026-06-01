<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Zoom */

$this->title = 'Create Zoom';
$this->params['breadcrumbs'][] = ['label' => 'Zooms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="zoom-create">

    <?php echo $this->render('_form-create', [
        'modelsZoom' => $modelsZoom,
        'cities' => $cities,
        'businessCategories' => $businessCategories,
    ]) ?>

</div>
