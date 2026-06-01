<?php

use backend\assets\BackendAsset;
use common\models\City;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\date\DatePicker;
use common\models\Period;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PeriodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Periods');
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/period-index.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="period-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a(
                '<span class="mdc-fab__icon material-icons">add</span>',
                ['create'],
                ['class' => 'mdc-fab', 'aria-label' => 'Add']
        ) ?>
    </p>

    <?php // Search ?>
    <div class="city-report-search">
        <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['index'], 'method' => 'get']); ?>
        <div class="container-fluid" style="margin: 0 -15px;">
            <div class="row">
                <div class="col-md-3">
                    <?= $form
                        ->field($searchModel, 'startDateInvoice')
                        ->label('Дата оплаты (начало)')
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
                        ->field($searchModel, 'endDateInvoice')
                        ->label('Дата оплаты (конец)')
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
    <?php //end Search ?>

    <?php try {
        echo GridView::widget([
            'dataProvider' => $dataProvider,
            'showPageSummary' => true,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'options' => [
                'class' => ['gridview', 'table-responsive'],
            ],
            'tableOptions' => [
                'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0', 'table-sm'],
            ],
            'columns' => [
                [
                    'attribute' => 'id',
                    'options' => ['style' => 'width: 5%'],
                ],
                [
                    'attribute' => 'business_id',
                    'options' => ['style' => 'width: 5%'],
                ],
                [
                    'attribute' => 'invoice_id',
                    'options' => ['style' => 'width: 5%'],
                ],
                [
                    'attribute' => 'city_id',
                    'label' => 'Город',
                    'value' => function ($model) {
                        return $model->business->city->name;
                    },
                    'filter' => ArrayHelper::map(City::find()->all(), 'id', 'name'),
                ],
                [
                    'attribute' => 'start_date',
                    'filter' => DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'start_date',
                        'language' => 'ru',
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                        ]
                    ])
                ],
                [
                    'attribute' => 'end_date',
                    'filter' => DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'end_date',
                        'language' => 'ru',
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                        ]
                    ])
                ],
                [
                    'attribute' => 'total',
                    'pageSummary' => function () use ($totals) {
                        return $totals['totals'];
                    }
                ],
                'description:ntext',
                [
                    'attribute' => 'invoice.paid_at',
                    'label' => 'Дата оплаты',
                    'value' => function (Period $model) {
                        if($model->invoice->paid_at) {
                            return $model->invoice->paid_at;
                        } else {
                            return 'Не оплачен';
                        }
                    }
                ],
                // 'created_at',
                // 'updated_at',
                [
                    'class' => \common\widgets\ActionColumn::class,
                    'options' => ['style' => 'width: 5%'],
                    'template' => '{view} {update} {delete}',
                ],
            ],
        ]);
    } catch (Exception $e) {
    } ?>

    <div class="card-footer">
        <?php echo getDataProviderSummary($dataProvider) ?>
    </div>
</div>
