<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\StatisticsCityCategorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Statistics City Categories';
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- /Search -->
<div class="city-report-search">
    <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['index'], 'method' => 'get']); ?>
    <div class="container-fluid" style="margin: 0 -15px;">
        <div class="row" style="display: flex; flex-direction: column;">
            <div>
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
            <div>
                <div class="col-md-2">
                    <?= $form
                        ->field($searchModel, 'city_id')
                        ->label('Город')
                        ->dropDownList(common\models\City::getCityList(), ['class'=>'form-control', 'prompt' => 'Все города'])
                    ?>
                </div>
                <div class="col-md-2">
                    <?= $form
                        ->field($searchModel, 'category_id')
                        ->label('Категория')
                        ->dropDownList(\common\models\Category::getCategoryList(), ['class'=>'form-control', 'prompt' => 'Все категории'])
                    ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <?= \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Сбросить', \yii\helpers\Url::to(['index']), [
                        'class' => 'btn btn-warning',
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
<!-- ./Search -->

<div class="statistics-city-category-index">

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => 0],
        'showHeader' => true,
        'showPageSummary' => true,
        'afterHeader' => [
            [
                'columns' => [
                    ['content' => '', 'tag' => 'td'],
                    ['content' => '', 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => '', 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => $totals['goalVisits'], 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => $totals['visits'], 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => '', 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => '', 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => '', 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => $totals['googleAdwordsClicks'], 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => $totals['yandexDirectClicks'], 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asDecimal($totals['googleAdwordsCost'], 2), 'options' => ['style' => ''], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asDecimal($totals['yandexDirectCost'], 2), 'options' => ['style' => ''], 'tag' => 'td'],
                ],
                'options' => [
                    'style' => 'background-color:#FCF8E3; font-weight: bold;',
                ],
            ],
        ],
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
                'attribute' => 'city_id',
                'label' => 'Город',
                'value' => function ($model) {
                    return $model->city->name;
                },
                //'filter' => Html::activeDropDownList($searchModel, 'city_id', \common\models\City::getCityList(), ['class'=>'form-control', 'prompt' => 'Все города']),
            ],
            [
                'attribute' => 'category_id',
                'label' => 'Категория',
                'value' => function ($model) {
                    return $model->category->name;
                },
                //'filter' => Html::activeDropDownList($searchModel, 'category_id', \common\models\Category::getCategoryList(), ['class'=>'form-control', 'prompt' => 'Все категории']),
            ],
            [
                'attribute' => 'goal_visits',
                'pageSummary' => function () use ($totals) {
                    return $totals['goalVisits'];
                },
            ],
            [
                'attribute' => 'visits',
                'pageSummary' => function () use ($totals) {
                    return $totals['visits'];
                },
            ],
            [
                'label' => 'Стоимость позиций на конец дня',
                'attribute' => 'positions_cost',
            ],
            [
                'label' => 'Платные объявления на конец дня',
                'attribute' => 'paid_listings',
            ],
            [
                'label' => 'Всего объявлений на конец дня',
                'attribute' => 'total_listings',
            ],
            [
                'attribute' => 'google_adwords_clicks',
                'pageSummary' => function () use ($totals) {
                    return $totals['googleAdwordsClicks'];
                },
            ],
            [
                'attribute' => 'yandex_direct_clicks',
                'pageSummary' => function () use ($totals) {
                    return $totals['yandexDirectClicks'];
                },
            ],
            [
                'attribute' => 'google_adwords_cost',
                'value' => function (\common\models\StatisticsCityCategory $model) {
                    return Yii::$app->formatter->asDecimal($model->google_adwords_cost, 2);
                },
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asDecimal($totals['googleAdwordsCost'], 2);
                },
            ],
            [
                'attribute' => 'yandex_direct_cost',
                'value' => function (\common\models\StatisticsCityCategory $model) {
                    return Yii::$app->formatter->asDecimal($model->yandex_direct_cost, 2);
                },
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asDecimal($totals['yandexDirectCost'], 2);
                },
            ],
        ],
    ]); ?>

</div>
