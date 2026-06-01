<?php

use backend\assets\BackendAsset;
use yii\grid\GridView;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\InvoiceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Оплаченные счета';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/invoice-index.css'), [
    'depends' => BackendAsset::class
]);
?>

<!-- /Search -->
<div class="city-report-search">
    <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['paid-invoices'], 'method' => 'get']); ?>
    <div class="container-fluid" style="margin: 0 -15px;">
        <div class="row">
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'groupBy')
                    ->label('Режим группировки')
                    ->dropDownList(['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'])
                ?>
            </div>
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'startDate')
                    ->label('Начало периода')
                    ->widget(DatePicker::class, [
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ?>
            </div>
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'endDate')
                    ->label('Конец периода')
                    ->widget(DatePicker::class, [
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <?= \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
<!-- ./Search -->

<div class="invoice-index">

    <?php
        echo GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                [
                    'label' => ($searchModel->groupBy === 'day') ? 'Дата' : 'Период',
                    'attribute' => 'startDate',
                    'value' => function ($cityReportSearch) use ($searchModel) {
                        // for day
                        if ($searchModel->groupBy === 'day') {
                            return Yii::$app->formatter->asDate($cityReportSearch['startDate'], 'dd.MM.y');
                        }

                        // for week, month
                        return Yii::$app->formatter->asDate($cityReportSearch['startDate'], 'dd.MM.y') . ' — '
                            . Yii::$app->formatter->asDate($cityReportSearch['endDate'], 'dd.MM.y');
                    },
                ],
                [
                    'label' => 'Сумма, BYN',
                    'attribute' => 'amount'
                ]
            ],
        ]);
     ?>

</div>
