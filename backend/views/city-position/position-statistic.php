<?php
$this->title = $cityModel->name;
$this->params['breadcrumbs'][] = ['label' => 'Позиции', 'url' => 'positions-country'];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="PositionStatistic">
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation"><?= \yii\helpers\Html::a('Уникальные', ['city-position/business-unique-positions', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
                <li role="presentation"><?= \yii\helpers\Html::a('Неуникальные (платные)', ['city-position/business-not-unique-positions-paid', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
                <li role="presentation"><?= \yii\helpers\Html::a('Неуникальные (бесплатные)', ['city-position/business-not-unique-positions-free', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
                <li role="presentation" class="active"><?= \yii\helpers\Html::a('Эффективность позиций', ['city-position/position-statistic', 'slug' => $slug, 'categoryID' => $categoryID]) ?></li>
            </ul>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <?php echo \kartik\grid\GridView::widget([
                'dataProvider' => $dataProvider,
                'summary' => false,
                'columns' => [
                    [
                        'label' => 'Тип позиции',
                        'attribute' => 'type',
                    ],
                    [
                        'label' => 'Цена позиции, Br',
                        'attribute' => 'price',
                        'format' => ['decimal', 0],
                        'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
                    ],
                    [
                        'label' => 'Достижение цели',
                        'attribute' => 'totalClicks',
                        'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
                        'value' => function ($model) {
                            return ($model->unique)
                                ? \Yii::$app->formatter->asInteger($model->totalClicks)
                                : \Yii::$app->formatter->asDecimal($model->totalClicks, 4);
                        },
                    ],
                    [
                        'label' => 'Стоимость цели, Br',
                        'attribute' => 'costClicks',
                        'format' => ['decimal', 2],
                        'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
