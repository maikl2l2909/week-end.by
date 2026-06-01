<?php

use common\helpers\SmartDateTimeFormatHelper;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\LongTermRentalSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend','Long term rentals');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="long-term-rental-index">

    <?= $this->render('_search', ['model' => $searchModel]); ?>

    <div class="clearfix"></div>

    <?= Html::a(Yii::t('backend', 'Create properties for long term'), ['create'], ['class' => 'btn btn-success']) ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($data) {
            if (isset($data->business) && $data->business->status == STATUS_ACTIVE) {
                return ['class' => 'success'];
            } else if (isset($data->business) && $data->business->status == STATUS_DELETED) {
                return ['class' => 'danger'];
            }
        },
        'columns' => [
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => function($data) {
                    if (isset($data->business->client_id)) {
                        return Html::a(
                            $data->business->client_id,
                            [
                                'client/view',
                                'id' => $data->business->client_id
                            ],
                            [
                                'title' => $data->business->client->lastname
                                    . " " . $data->business->client->company_name
                                    . " " . $data->business->client->secondname
                            ]
                        );
                    }
                }
            ],
            [
                'attribute' => 'business_id',
            ],
            [
                'attribute' => 'user_id',
                'value' => function($data) {
                    if (isset($data->business)) {
                        return isset($data->business->client) ? $data->business->client->user_id : 'Не указан клиент!';
                    } else {
                        return 'Нет бизнес-объекта';
                    }
                },
                'label' => 'ID Пользователя'
            ],
            'id',
            [
                'attribute' => 'address',
                'format' => 'raw',
                'value' => function($data){
                    return Html::a(($data->business ? $data->business->city->name : '') . ', ' . $data->address, ['long-term-rental/view', 'id' => $data->id])
                        . '<div class="mdc-list-item__secondary-text">'
                        . ($data->rooms == 100 ? 'Студия' : 'Комнат ' . $data->rooms)
                        . (!empty($data->position) ? ' · Позиция ' . $data->position : '')
                        . '</div>';
                },
                'filter' => false,
            ],
            [
                'label' => 'Телефоны',
                'attribute' => 'phone',
                'format'=>'raw',
                'value' => function ($model){
                    if ($model->business) {
                        return implode("<br> " , ArrayHelper::map($model->business->businessPhones, 'id', 'phone'));
                    } else {
                        return 'Нет бизнес-объекта';
                    }
                }
            ],
            [
                'attribute' => 'business.status',
                'value' => function (\common\models\LongTermRental $model) {
                    return $model::STATUSES[$model->business->status];
                }
            ],
            [
                'attribute' => 'created_at',
                'format' => 'html',
                'value' =>function ($model) {
                    return SmartDateTimeFormatHelper::go($model->business->created_at);
                },
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
