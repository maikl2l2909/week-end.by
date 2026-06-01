<?php

use common\models\City;
use common\models\CityDistrict;
use common\models\Client;
use common\models\Neighbourhood;
use common\models\Street;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = $model->address;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Properties for long term'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="long-term-rental-view">

    <p>
        <?php echo Html::a(Yii::t('backend','Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend','Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]);
        ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'slug',
            'business_id',
            'address',
            'rooms',
            'price',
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
            'description:ntext',
            [
                'label' => 'Город',
                'value' => City::findOne($model->business->city_id)->name,
            ],
            [
                'label' => 'Район',
                'value' => CityDistrict::findOne($model->city_district_id)->name,
            ],
            [
                'label' => 'Микрорайон',
                'value' => Neighbourhood::findOne($model->neighbourhood_id)->name,
            ],
            [
                'label' => 'Клиент',
                'value' => $model->business->client_id,
            ],
            [
                'label' => Yii::t('common', 'Metro stations'),
                'value' => $metroStationsNames
                    ? implode(', ', $metroStationsNames)
                    : null,
            ],
            'business.created_by',
            'business.updated_by',
            'business.created_at',
            'business.updated_at',
            [
                'label' => 'Улица',
                'value' => isset($model->street_id) ? Street::findOne($model->street_id)->name : '(Не выбрано)',
            ],
            'house_number'
        ],
    ]) ?>

</div>
