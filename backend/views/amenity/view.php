<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\Amenity;

/* @var $this yii\web\View */
/* @var $model common\models\Amenity */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Amenities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="amenity-view">

    <p>
        <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'category_id',
                'value' => function (Amenity $model) {
                    return $model->category->name;
                },
            ],
            'name',
            'active:boolean',
            'created_at:datetime',
            'updated_at:datetime',
            'created_by',
            'updated_by',
            'label',
        ],
    ]) ?>

</div>
