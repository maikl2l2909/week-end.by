<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Neighbourhood */

$this->title = Yii::t('backend', 'Create Neighbourhood');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Neighbourhoods'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="neighbourhood-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'activeCityList' => $activeCityList,
    ]) ?>

</div>
