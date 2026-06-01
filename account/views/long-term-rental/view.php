<?php

use common\models\City;
use common\models\CityDistrict;
use common\models\Client;
use common\models\Neighbourhood;
use common\models\Street;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\LongTermRental */

$this->title = $model->address;
?>

<div class="property-view">
    <div class="card shadow mb-4">
        <div class="card-body">

            <p>
                <?php echo Html::a(Yii::t('backend','Update'), ['update', 'adID' => $model->business_id], ['class' => 'btn btn-primary']) ?>
                <?php echo Html::a(Yii::t('backend','Delete'), ['delete', 'adID' => $model->business_id], [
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
                    'address',
                    'rooms',
                    'price',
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
                        'value' => function (\common\models\LongTermRental $model) {
                            return $model->neighbourhood_id ? Neighbourhood::findOne($model->neighbourhood_id)->name : '(Не выбрано)';
                        },
                    ],
                    [
                        'label' => 'Станция метро',
                        'value' => function (\common\models\LongTermRental $model) {
                            return isset($model->subwayStations)
                                ? implode( ', ', ArrayHelper::getColumn($model->subwayStations, 'name'))
                                : null;
                        }
                    ],
                    'business.created_by',
                    [
                        'label' => 'Улица',
                        'value' => isset($model->street_id) ? Street::findOne($model->street_id)->name : '(Не выбрано)',
                    ],
                    'house_number'
                ],
            ]) ?>
        </div>
    </div>
</div>
