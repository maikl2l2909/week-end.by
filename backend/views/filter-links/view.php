<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */

$this->title = $model->link_text;
$this->params['breadcrumbs'][] = ['label' => 'Filter Links', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-links-view">

    <p>
        <?php echo Html::a('Create', ['create', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
        <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы действительно хотите удалить эту ссылку?',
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
                'value' => $model->category->name,
            ],
            [
                'attribute' => 'city_id',
                'value' => $model->city->name,
            ],
            [
                'attribute' => 'group_id',
                'value' => $model->group->name,
            ],
            'link_text',
            'query_params',
            'alias',
            [
                'attribute' => 'status',
                'value' => $model->status === 1 ? 'Да' : 'Нет',
            ],
            'click_counter',
            'created_at:datetime',
            'updated_at:datetime',
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
