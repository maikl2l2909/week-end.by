<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Scale Maps');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="scale-map-index">
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            'value',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}', 
            ],
        ],
    ]); ?>

</div>
