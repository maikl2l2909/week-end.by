<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Курсы валют на сегодня';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="exchange-rates-daily-index">


    <p>
        <?php echo Html::a('Create Exchange Rates Daily', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'label' => 'Буквенный код',
                'attribute' => 'code',
            ],
            [
                'label' => 'Название валюты',
                'attribute' => 'name',
            ],
            [
                'label' => 'Курс к 1 бел рублю',
                'attribute' => 'value',
            ],
            [
                'label' => 'Подпись валюты',
                'attribute' => 'currency_designation',
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}',
            ],
        ],
    ]); ?>

</div>
