<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;
use common\models\Stomatology;
use common\models\Business;
use common\models\BusinessPhone;
use backend\assets\DateRangePickerAsset;
DateRangePickerAsset::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Stomatology */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Stomatologies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stomatology-view">

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#place-view-home" aria-controls="place-view-home" role="tab" data-toggle="tab">Информация</a></li>
        <li role="presentation"><a href="#place-view-statistic" aria-controls="place-view-statistic" role="tab" data-toggle="tab">Статистика</a></li>
    </ul>

    <!-- Tab panels -->
    <div class="tab-content">
        <? //Информация ?>
        <div role="tabpanel" class="tab-pane active" id="place-view-home">
            <p><?= Html::a('Карточка во фронтенде', \yii\helpers\Url::to( preg_replace('|/$|', '', env('FRONTEND_URL')) . '/' . $model->business->city->slug . '/stomatology/' . $model->slug, true), ['target' => '_blank']) ?></p>

            <p>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a(Yii::t('backend', 'Update Work Time'), ['time', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            </p>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'business.client_id',
                    'business_id',
                    'id',
                    'slug',
                    'name',
                    'description:ntext',
                    'address',
                    'business.city_id',
                    'city_district_id',
                    'neighbourhood_id',
                    'metro_station_id',
                    [
                        'label' => 'Телефоны',
                        'format'=>'raw',
                        'value' => function ($model){
                            $modelBusiness = Business::find()->where(['business_object_id' => $model->id, 'category_id' => Stomatology::BUSINESS_CATEGORY])->one();
                            $modelBusinessPhone = BusinessPhone::find()->where(['business_id' => $modelBusiness->id])->all();
                            return implode(", " , ArrayHelper::map($modelBusinessPhone, 'id', 'phone'));
                        }
                    ],
                    'our_phone',
                    [
                        'label' => Yii::t('backend', 'Fix Phone'),
                        'value' => function ($model) {
                            return ($model->fix_phone) ? 'да' : 'нет';
                        }
                    ],
                    'email:email',
                    'UNP',
                    'site',
                    'parking',
                    'lat',
                    'lng',
                    'installment',
                    'children',
                    'halva',
                    'card_payments',
                    'business.status',
                    'position',
                    'other:ntext',
                    'created_at',
                    'updated_at',
                    'created_by',
                    'updated_by',
                ],
            ]) ?>
        </div>
        <? //Cтатистика ?>
        <div role="tabpanel" class="tab-pane" id="place-view-statistic">
            <?= $this->render('_date-range-picker-form', ['id' => $model->id]) ?>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <td>Просмотры объявления</td>
                    <td>Просмотры телефона</td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="st1"><span></span></td>
                    <td class="st2"><span></span></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
