<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Place;
use common\models\Business;
use common\models\BusinessPhone;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\helpers\Url;
use backend\assets\DateRangePickerAsset;
DateRangePickerAsset::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Place */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Places'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$cuisine = ArrayHelper::map($model->cuisine, 'id', 'name');
$amenity = ArrayHelper::map($model->business->amenity, 'id', 'name');
?>
<div class="place-view">

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#place-view-home" aria-controls="place-view-home" role="tab" data-toggle="tab">Информация</a></li>
        <li role="presentation"><a href="#place-view-statistic" aria-controls="place-view-statistic" role="tab" data-toggle="tab">Статистика</a></li>
        <li role="presentation"><a href="#place-view-time" aria-controls="place-view-time" role="tab" data-toggle="tab">Время работы</a></li>
        <li role="presentation"><a href="#place-view-reservation" aria-controls="place-view-reservation" role="tab" data-toggle="tab">Заказы столиков</a></li>
    </ul>
    <br>

    <!-- Tab panels -->
    <div class="tab-content">
        <? //Информация ?>
        <div role="tabpanel" class="tab-pane active" id="place-view-home">
            <p><?= Html::a('Карточка заведения во фронтенде', \yii\helpers\Url::to( preg_replace('|/$|', '', env('FRONTEND_URL')) . '/' . $model->business->city->slug . '/' . $model->placeType->slug . '/' . $model->slug, true), ['target' => '_blank']) ?></p>

            <p>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]) ?>
            </p>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'business.client_id',
                    'business_id',
                    'id',
                    'slug',
                    [
                        'label' => 'Тип заведения',
                        'attribute' => 'placeType.name',
                    ],
                    'name',
                    [
                        'label' => 'Телефоны',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::PHONE])->all();
                            return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    [
                        'label' => 'Viber',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::VIBER])->all();
                            return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    [
                        'label' => 'WhatsApp',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Place::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->andWhere(['type' => BusinessPhone::WHATSAPP])->all();
                            return implode("" , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    [
                        'label' => 'Кол-во кликов на "Показать телефон"',
                        'value' => $model->business->getMetricClicks()->count(),
                    ],
                    [
                        'label' => 'Кол-во добавлений в избранное',
                        'value' =>  $model->business->favorite_counter,
                    ],
                    [
                        'label' => 'Кол-во открытий объявлений',
                        'value' => $model->business->getMetricViews()->count(),
                    ],
                    'our_phone',
                    [
                        'label' => Yii::t('backend', 'Fix Phone'),
                        'value' => function ($model) {
                            return ($model->fix_phone) ? 'да' : 'нет';
                        }
                    ],
                    'email',
                    'email_recipient',
                    [
                        'label' => Yii::t('common', 'Email Personal'),
                        'attribute' => function ($model) {
                            return $model->business->client->email ?? null;
                        },
                    ],
                    [
                        'label' => Yii::t('backend', 'Our Email'),
                        'attribute' => function($model){
                            return ($model->our_email) ? 'да' : 'нет';
                        },
                    ],
                    'address',
                    [
                        'label' => Yii::t('backend', 'City'),
                        'attribute' => 'business.city.name',
                    ],
                    [
                        'label' => Yii::t('backend', 'Metro Station'),
                        'attribute' => 'metroStations.name',
                    ],
                    [
                        'label' => Yii::t('common', 'Out of city'),
                        'attribute' => function($model){
                            return ($model->out_of_city) ? 'да' : 'нет';
                        },
                    ],
                    'business.status',
                    [
                        'label' => Yii::t('backend', 'Position'),
                        'attribute' => 'position',
                    ],
                    'description:ntext',
                    [
                        'label' => Yii::t('backend', 'Lat'),
                        'attribute' => 'lat',
                    ],
                    [
                        'label' => Yii::t('backend', 'Lng'),
                        'attribute' => 'lng',
                    ],
                    'place_type_id',
                    [
                        'attribute' => 'cuisineArray',
                        'value' => $cuisine ? implode(', ', $cuisine) : null,
                    ],
                    'guest_count',
                    'business.client.company_name',
                    'average_check',
                    [
                        'label' => 'Дата открытия',
                        'attribute' => function($model){
                            return date('d-m-Y',$model->opening_date);
                        },
                    ],
                    [
                        'label' => Yii::t('backend', 'Amenities'),
                        'attribute' => 'amenityArray',
                        'value' => $amenity ? implode(', ', $amenity) : null,
                    ],
                    [
                        'label' => Yii::t('backend', 'Activate Promotional Code'),
                        'attribute' => 'promo_status',
                        'format' => 'boolean',
                    ],
                    [
                        'label' => Yii::t('backend', 'Rent Hall'),
                        'attribute' => 'rent_hall',
                        'format' => 'boolean',
                    ],
                    [
                        'label' => 'Ссылка на видео (youtube.com)',
                        'value' => function ($model) {
                            if(isset($model->business->videos[0]) && $model->business->videos[0]->link != '') {
                                $link = $model->business->videos[0]->link;
                            } else {
                                $link = 'нет';
                            }

                            return $link;
                        }
                    ],
                    'business.created_at:datetime',
                    'business.updated_at:datetime',
                    'business.created_by',
                    'business.updated_by',
                    'fix_on_first_position:boolean',
                ],
            ]) ?>
        </div>
        <? //Cтатистика ?>
        <div role="tabpanel" class="tab-pane" id="place-view-statistic">
            <?= $this->render('_date-range-picker-form', ['id' => $model->id]) ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Просмотры объявления</th>
                        <th>Уникальные просмотры</th>
                        <th>Просмотры телефона</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="st1"><span></span></td>
                        <td class="st0"><span></span></td>
                        <td class="st2"><span></span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <? //Время работы ?>
        <div role="tabpanel" class="tab-pane" id="place-view-time">
            <?= $this->render('_openingHoursForm', [
                'model' => $modelTime,
            ]) ?>
        </div>
        <? //Заказы столиков ?>
        <div role="tabpanel" class="tab-pane" id="place-view-reservation">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'rowOptions' => function ($model) {
                    switch ($model->status) {
                        case 0:
                            return ['class' => 'warning'];
                            break;
                        case 1:
                            return ['class' => 'success'];
                            break;
                        case 2:
                            return ['class' => 'danger'];
                            break;
                        case 3:
                            return ['class' => 'info'];
                            break;
                    }
                    if($model->status == 0) {
                        return ['class' => 'info'];
                    }
                },
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'id',
                    'place.name',
                    'user_name',
                    'user_phone',
                    'reservation_date:datetime',
                    [
                        'label' => Yii::t('backend', 'Timer'),
                        'value' => function ($model) {
                            $datetime1 = new DateTime("now");
                            $datetime2 = new DateTime(date('d-m-Y H:i:s', $model->created_at));
                            $interval = $datetime1->diff($datetime2);
                            if($model->status == 0) {
                                $timer = $interval->format('%i минут');
                                if($interval->h > 0) {
                                    $timer = $interval->format('%h часов, ').$timer;
                                }
                                if($interval->d > 0) {
                                    $timer = $interval->format('%d дней, ').$timer;
                                }
                                return $timer;
                            } else {
                                return false;
                            }
                        },
                    ],
                    // 'guests',
                    [
                        'attribute' => 'guests',
                        'value' => function ($model) {
                            return $model->guests >= 21 ? '20+' : $model->guests;
                        },
                    ],
                    //'comment:ntext',
                    //'ip',
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            switch ($model->status) {
                                case 0:
                                    return 'Ожидает';
                                    break;
                                case 1:
                                    return 'Подтвержден';
                                    break;
                                case 2:
                                    return 'Отклонен';
                                    break;
                                case 3:
                                    return 'Наш звонок';
                                    break;
                            }
                        }
                    ],
                    'created_at:datetime',
                    //'updated_at:datetime',

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template'=>'{view} {update} {delete}',
                        'urlCreator' => function ($action, $model, $key, $index) {
                            if ($action === 'view') {
                                return Url::toRoute(['table-reservation/view', 'id' => $model->id]);
                            }
                            if ($action === 'update') {
                                return Url::toRoute(['table-reservation/update', 'id' => $model->id]);
                            }
                            if ($action === 'delete') {
                                return Url::toRoute(['table-reservation/delete', 'id' => $model->id]);
                            }
                        }
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

