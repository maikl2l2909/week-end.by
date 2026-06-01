<?php

use backend\assets\BackendAsset;
use common\helpers\SmartDateTimeFormatHelper;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Inflector;
use yii\helpers\StringHelper;
use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\Client */

$this->title = Yii::t('backend', 'Client') . ' № ' . $client->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Clients'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/client-view.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="client-view">
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell">

                <h2 class="mdc-typography mdc-typography--headline6">Информация</h2>

                <p><?= Html::a(
                        '<i class="material-icons mdc-button__icon">edit</i><span class="mdc-button__label">' .Yii::t('backend', 'Update') . '</span>',
                        ['update', 'id' => $client->id],
                        ['class' => 'mdc-button mdc-ripple-upgraded']
                    ) ?></p>

                <?php try {
                    echo DetailView::widget([
                        'model' => $client,
                        'attributes' => [
                            'user_id',
                            'id',
                            'company_name',
                            'secondname',
                            'lastname',
                            'email:email',
                            'birthday:date',
                            'comments:ntext',
                            'created_at:datetime',
                            'updated_at:datetime',
                        ],
                    ]);
                } catch (Exception $e) {
                } ?>
            </div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-8-desktop">
                <?php foreach ($propertyDataProvider as $dataProvider) { ?>
                    <?php if (!empty($dataProvider->getModels())) { ?>
                        <h2 class="mdc-typography mdc-typography--headline6">
                            <?php
                            $h1 = '';
                            switch (substr($dataProvider->query->modelClass, 14)) {
                                case 'Property'    : $h1 = 'Properties'; break;
                                case 'Place'       : {
                                    $place_type_id = $dataProvider->getModels()[0]->place_type_id;
                                    $h1 = !empty($place_type_id) ?
                                        ($place_type_id == 2 ? 'Рестораны' : 'Кафе')  :
                                        'Place'; break;
                                }
                                case 'Homestead'   : $h1 = 'Homesteads'; break;
                                case 'Stomatology' : $h1 = 'Stomatologies'; break;
                            }; ?>
                            <?= Yii::t('backend', $h1)?>
                        </h2>

                        <p><?= Html::a(
                                '<i class="material-icons mdc-button__icon">add</i><span class="mdc-button__label">' . Yii::t('backend', 'Add') . '</span>',
                                [strtolower(substr($dataProvider->query->modelClass, 14)) . '/create', 'client_id' => $client->id],
                                ['class' => 'mdc-button mdc-ripple-upgraded']
                            ) ?></p>

                        <ul class="mdc-list mdc-list--two-line mdc-list--avatar-list list--avatar-list">
                            <?php foreach ($dataProvider->getModels() as $model) { ?>
                                <?php
                                $typeBusiness = lcfirst(Inflector::classify($model->business->category->name_eng));
                                ?>
                                <li class="mdc-list-item" tabindex="0">
                                    <?php echo Html::a('', ["{$typeBusiness}/view", 'id' => $model->id]) ?>

                                    <?php try {
                                        $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => isset($model->business->photos[0]) ? $model->business->photos[0]['path'] : '',
                                            'w' => 100,
                                            'h' => 56,
                                            'q' => 85
                                        ], true);
                                    } catch (InvalidConfigException $e) {
                                    } ?>
                                    <span class="mdc-list-item__graphic list-item__graphic" style="background-image: url('<?php echo $backgroundImageURL ?>')"></span>
                                    <span class="mdc-list-item__text">
                                        <span class="mdc-list-item__primary-text"><?php echo $model->business->city->name ?>, <?php echo $model->business->$typeBusiness->address ?></span>
                                        <span class="mdc-list-item__secondary-text"><?php
                                            echo !empty($model->rooms) ? ($model->rooms == 100 ? 'Студия' : 'Комнат ' . $model->rooms) : '';
                                            echo !empty($model->position) ? ' · Позиция ' . $model->position : '';
                                            echo !empty($model->business->id) ? ' · Id бизнеса: ' . $model->business->id : '';
                                            ?>
                                        </span>
                                    </span>
                                    <span class="mdc-list-item__meta" title="Создано"><?php echo SmartDateTimeFormatHelper::go($model->business->created_at) ?></span>
                                </li>
                            <?php } ?>
                        </ul>

                        <?php /*echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'rowOptions' => function ($data) {
                                switch ($data->business->status) {
                                    case Yii::t('backend', 'Active') :
                                        return ['class' => 'success'];
                                        break;
                                    case Yii::t('backend', 'Deleted') :
                                        return ['class' => 'danger'];
                                        break;
                                }
                            },
                            'columns' => [
                                'id',
                                'business_id',
                                [
                                    'label' => 'Название',
                                    'content'=>function($data){
                                        if(isset($data->name) && !empty($data->name)) {
                                            return $data->name;
                                        } else {
                                            return '-';
                                        }

                                    }
                                ],
                                'address',
                                [
                                    'label' => 'Город',
                                    'value' => 'business.city.name',
                                ],
                                [
                                    'attribute' => 'business.status',
                                    'content' => function($data) {
                                        switch ($data->business->status) {
                                            case '1':
                                                $data->business->status = Yii::t('backend', 'Active');
                                                break;
                                            case '0':
                                                $data->business->status = Yii::t('backend', 'Inactive');
                                                break;
                                            case '2':
                                                $data->business->status = Yii::t('backend', 'Deleted');
                                                break;
                                        }
                                        return $data->business->status;
                                    },
                                ],
                                'position',
                                'created_at:datetime',
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'template'=>'{view} {update} {delete}',
                                    'urlCreator' => function ($action, $model, $key, $index) {
                                        $route = Inflector::camel2id(StringHelper::basename($model->className()), $separator = '-', $strict = false);
                                        if ($action === 'view') {
                                            return Url::toRoute([$route.'/view', 'id' => $model->id]);
                                        }
                                        if ($action === 'update') {
                                            return Url::toRoute([$route.'/update', 'id' => $model->id]);
                                        }
                                        if ($action === 'delete') {
                                            return Url::toRoute([$route.'/delete', 'id' => $model->id]);
                                        }
                                    }
                                ],
                            ],
                        ]); */?>
                    <? } ?>
                <? } ?>
            </div>

            <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#panel1">Счета</a></li>
                    <li ><a data-toggle="tab" href="#panel2">Телефоны</a></li>
                </ul>

                <div class="tab-content">
                    <div id="panel1" class="tab-pane fade in active">
                        <br>
                        <p>
                            <?= Html::a(Yii::t('backend', 'Create Invoice'), ['invoice/create', 'client_id' => $client->id], ['class' => 'btn btn-success']) ?>
                        </p>
                        <?php \yii\widgets\Pjax::begin(['id' => 'invoice']) ?>
                        <?= GridView::widget([
                            'dataProvider' => $invoiceModels,
                            //'filterModel' => $searchModel,
                            'columns' => [
                                //['class' => 'yii\grid\SerialColumn'],

                                'id',
                                'client_id',
                                'total',
                                'billed_at',
                                'due_date',
                                'paid_at',
                                'description:ntext',
                                'created_at:datetime',
                                'updated_at:datetime',
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'template'=>'{duplicate} {view} {update}',
                                    'controller' => 'invoice',
                                    'buttons' => [
                                        'duplicate' => function ($url) {
                                            return Html::a(
                                                '<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="sheep" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="svg-inline--fa fa-sheep fa-w-20 fa-2x" style="height: 16px; width: 16px;"><path fill="currentColor" d="M622.25 105.96L576 83.22V64c0-17.67-14.33-32-32-32h-64c0-17.67-14.33-32-32-32s-32 14.33-32 32v76.82c-17.53-15.92-47.07-15.86-64.62.42-8.6-8.16-20.16-13.24-32.99-13.24-12.47 0-24 4.8-32.64 12.8-8.64-8-19.83-12.8-32.64-12.8-12.47 0-24 4.8-32.31 12.8-8.64-8-20.16-12.8-32.64-12.8-13.12 0-24.97 5.44-33.61 13.75-11.19-9.28-26.23-13.75-41.59-10.23-17.59 3.84-31.03 16.95-35.84 33.28-16.64-2.88-34.23 3.2-45.44 17.28-11.52 14.08-13.44 32.64-7.03 48.31C9.92 206.72 0 222.39 0 240.31c0 18.23 10.23 33.92 24.95 41.92-6.41 15.69-4.16 34.23 7.05 48.31 11.52 14.09 29.11 20.17 45.75 17.28 4.08 13.61 14.64 24.76 28.47 30.27l-6.14 16.38a63.973 63.973 0 0 0-2.16 38l16.85 67.41A16.002 16.002 0 0 0 130.29 512h65.96c10.41 0 18.05-9.78 15.52-19.88l-18.31-73.26 14.76-39.36c4.73-2.15 9.22-4.78 12.9-8.31 8.64 8 20.17 12.81 32.64 12.81 12.48 0 24-4.81 32.64-12.81 8.64 8 19.84 12.81 32.64 12.81 12.52 0 23.87-4.98 32.39-12.97.17.16.4.21.57.37V496c0 8.84 7.16 16 16 16h64c8.84 0 16-7.16 16-16V330.67L483.5 307a64.009 64.009 0 0 0 28.5-53.25V192h87.66c9.26 0 17.76-4.9 22.37-12.94 7.59-13.26 17.98-33.45 17.98-44.59a31.798 31.798 0 0 0-17.76-28.51zM512 112c-8.84 0-16-7.16-16-16s7.16-16 16-16 16 7.16 16 16-7.16 16-16 16z" class=""></path></svg>',
                                                $url,
                                                ['title' => 'Клонировать', 'data-pjax' => '0', 'style' => 'margin: 0 10px']
                                            );
                                        },
                                    ],
                                ],
                            ],
                        ]); ?>
                        <?php \yii\widgets\Pjax::end() ?>
                    </div>
                    <div id="panel2" class="tab-pane fade">
                        <br>
                        <p>
                            <?= Html::a(Yii::t('backend', 'Create Phone'), ['client-phone/create', 'client_id' => $client->id], ['class' => 'btn btn-success']) ?>
                        </p>
                        <?php \yii\widgets\Pjax::begin(['id' => 'client-phones']) ?>
                        <?= GridView::widget([
                            'dataProvider' => $phoneModels,
                            // 'filterModel' => $searchModel,
                            'columns' => [
                                [
                                    'attribute' => 'phone',
                                    'value' => function ($phoneModels) {
                                        return Html::a($phoneModels->phone, ['client-phone/update', 'id' => $phoneModels->id], ['target' => '_blank']);
                                    },
                                    'format' => 'raw',
                                ],
                                [
                                    'attribute' => 'type',
                                    'value' => function ($model) {
                                        return \common\enums\ClientPhoneType::getLabel($model->type);
                                    }
                                ],
                                'comment',
                            ],
                        ]); ?>
                        <?php \yii\widgets\Pjax::end() ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
