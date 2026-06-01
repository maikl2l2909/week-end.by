<?php

use backend\assets\BackendAsset;
use common\helpers\SmartDateTimeFormatHelper;
use common\models\City;
use common\models\Property;
use common\models\Business;
use common\models\BusinessPhone;
use frontend\assets\FrontendAsset;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PropertySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $complaintData array */

$this->title = Yii::t('backend', 'Properties');
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/property-index.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="property-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

        <a href="<?php echo Url::to(['create']) ?>"
           class="mdc-button">
            <div class="mdc-button__ripple"></div>
            <i class="material-icons mdc-button__icon" aria-hidden="true">add</i>
            <span class="mdc-button__label"><?php echo Yii::t('account', 'Add') ?></span>
        </a>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($data) {
            if (isset($data->business) && $data->business->status == Yii::t('backend', 'Active')) {
                return ['class' => 'success'];
            }
        },
        'columns' => [
            [
                'attribute' => 'client_id',
                'options' => ['style' => 'width: 5%'],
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
                'options' => ['style' => 'width: 5%'],
                // 'visible' => Yii::$app->user->can('administrator')
            ],
            [
                'attribute' => 'user_id',
                'options' => ['style' => 'width: 5%'],
                'format' => 'raw',
                'value' => function($data) {
                    if (isset($data->business)) {
                        return isset($data->business->client) ? Html::a($data->business->client->user_id, ['user/view', 'id' => $data->business->client->user_id]) : 'Не указан клиент!';
                    } else {
                        return 'Нет бизнес-объекта';
                    }
                },
                'label' => 'ID Пользователя'
            ],
            [
                'attribute' => 'id',
                'options' => ['style' => 'width: 5%'],
            ],
            [
                'attribute' => 'address',
                'format' => 'raw',
                'value' => function($data){
                    return Html::a(($data->business ? $data->business->city->name : '') . ', ' . $data->address, ['property/view', 'id' => $data->id])
                        . '<span class="mdc-list-item__secondary-text">'
                        . ($data->rooms == 100 ? 'Студия' : 'Комнат ' . $data->rooms)
                        . (!empty($data->position) ? ' · Позиция ' . $data->position : '')
                        . '</span>';
                },
                'filter' => false,
            ],
            // 'guests',
            // 'price',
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
            'email:email',
            // 'owner_name',
            // 'description:ntext',
            // 'city_id',
            // 'city_district_id',
            // 'neighbourhood_id',
            // 'metro_station_id',
            // 'lat',
            // 'lng',
            // 'created_by',
            // 'updated_by',
            [
                'attribute' => 'status',
                'content' => function($data) {
                    if (isset($data->business)) {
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
                    } else {
                        return 'Нет бизнес-объекта';
                    }
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ '1' => Yii::t('backend', 'Active'), '0' => Yii::t('backend', 'Inactive'), '2' => Yii::t('backend', 'Deleted')], ['class'=>'form-control', 'prompt' => '']),
            ],
            /*[
                'class'=>\common\grid\EnumColumn::className(),
                'attribute'=>'status',
                'enum'=>[
                    Yii::t('backend', 'Active'),
                    Yii::t('backend', 'Inactive')
                ]
            ],*/
            // 'position',
            [
                'attribute' => 'created_at',
                'value' =>function ($model) {
                    return isset($model->business->created_at) ? SmartDateTimeFormatHelper::go($model->business->created_at) : '';
                },
            ],
            [
                'label' => 'Улица',
                'attribute' => 'streetName',
                'value' => function ($data) {
                    return isset($data->street->name) ? $data->street->name : 'Улица не выбрана';
                }

            ],
            // 'updated_at',
            // 'clicked_at',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
