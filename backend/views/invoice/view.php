<?php

use backend\assets\BackendAsset;
use yii\base\InvalidConfigException;
use yii\bootstrap\Modal;
use yii\grid\CheckboxColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Invoice */
/* @var $searchModel backend\models\search\PeriodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Счёт № ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Счета', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/invoice-view.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="invoice-view">
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell">
                <h2 class="mdc-typography--headline6">Информация</h2>

                <p>
                    <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                    <?php echo Html::a('Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this item?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </p>

                <?php try {
                    echo DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'id',
                            'client_id',
                            'total',
                            'billed_at',
                            'due_date',
                            'paid_at',
                            'status',
                            'description:ntext',
                            'created_at:datetime',
                            'updated_at:datetime',
                        ],
                    ]);
                } catch (Exception $e) {
                } ?>
            </div>
            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8">
                <div class="mdc-card mdc-card--outlined">
                    <h2 class="mdc-typography--headline6" style="padding: 16px 16px 0; margin: 0">Периоды</h2>

                    <ul class="mdc-list mdc-list--two-line mdc-list--avatar-list list--avatar-list">
                        <?php foreach ($periods as $index => $period) { ?>
                            <li class="mdc-list-item" tabindex="0">
                                <?php try {
                                    $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => $period->business->photos[0]['path'],
                                        'w' => 100,
                                        'h' => 56,
                                        'q' => 85
                                    ], true);
                                } catch (InvalidConfigException $e) {
                                } ?>
                                <span class="mdc-list-item__graphic list-item__graphic" style="background-image: url('<?php echo $backgroundImageURL ?>')"></span>
                                <span class="mdc-list-item__text">
                                    <span class="mdc-list-item__primary-text"><?php echo $period->business->city->name ?>, <?php echo $period->business->property->address ?></span>
                                    <span class="mdc-list-item__secondary-text"><?php echo Yii::$app->formatter->asDate($period->start_date) . '&ndash;' . Yii::$app->formatter->asDate($period->end_date) ?></span>
                                </span>
                                <?php Modal::begin([
                                    'header' => '<h4>Период № ' . $period->id . '</h4>',
                                    'toggleButton' => [
                                        'label' => 'edit',
                                        'class' => 'mdc-list-item__meta material-icons',
                                        'tag' => 'a',
                                        'tabindex' => '-1',
                                    ],
                                ]); ?>

                                <?php $form = ActiveForm::begin(); ?>

                                <?php // echo $form->field($period, "[$index]id")->label($period->id); ?>

                                <?php echo $form->field($period, "[$index]business_id"); ?>

                                <?php echo $form->field($period, "[$index]start_date")->widget(DatePicker::class, [
                                    'language' => 'ru',
                                    'dateFormat' => 'yyyy-MM-dd',
                                    'options' => ['class' => 'form-control'],
                                ]); ?>

                                <?php echo $form->field($period, "[$index]end_date")->widget(DatePicker::class, [
                                    'language' => 'ru',
                                    'dateFormat' => 'yyyy-MM-dd',
                                    'options' => ['class' => 'form-control'],
                                ]); ?>

                                <?php echo $form->field($period, "[$index]total"); ?>

                                <?php echo $form->field($period, "[$index]description"); ?>

                                <div class="form-group">
                                    <div>
                                        <?= Html::submitButton('Сохранить', ['class' => 'mdc-button']) ?>
                                    </div>
                                </div>

                                <?php ActiveForm::end(); ?>

                                <?php Modal::end(); ?>
                            </li>
                            <hr class="mdc-list-divider mdc-list-divider--inset">
                        <?php } ?>
                    </ul>
                </div>

                <?php try {
                    echo GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => null,
                        'summary' => false,
                        'columns' => [
                            'id',
                            'business_id',
                            'invoice_id',
                            'start_date:date',
                            'end_date:date',
                            'total',
                            'description:ntext',
                            // 'created_at',
                            // 'updated_at',

                            [
                                'class' => 'yii\grid\ActionColumn',
                                'urlCreator' => function ($action, $model) {
                                    if ($action === 'view') {
                                        $url = Url::to(['period/view', 'id' => $model->id ]);
                                        return $url;
                                    }

                                    if ($action === 'update') {
                                        $url = Url::to(['period/update', 'id' => $model->id ]);
                                        return $url;
                                    }

                                    if ($action === 'delete') {
                                        $url = Url::to(['period/delete', 'id' => $model->id ]);
                                        return $url;
                                    }
                                }
                            ],
                        ],
                    ]);
                } catch (Exception $e) {
                } ?>

                <?php Modal::begin([
                    'header' => '<h4>Новый период</h4>',
                    'toggleButton' => [
                        'label' => '<span class="mdc-fab__icon material-icons">add</span>',
                        'class' => 'mdc-fab',
                        'aria-label' => 'Add',
                    ],
                ]);

                echo $this->render('/period/_form', [
                    'model' => $newPeriod,
                ]);

                Modal::end(); ?>
            </div>
        </div>
    </div>
</div>
