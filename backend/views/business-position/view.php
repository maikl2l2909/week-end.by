<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\BusinessPosition */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Business Positions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="business-position-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'city_id',
            'category_id',
            'business_id',
            'type',
            'price',
            'next_price',
            'unique',
            'count_free_adverts',
        ],
    ]) ?>

</div>
