<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ClientPhoneRoleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Client Phone Roles';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-phone-role-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Client Phone Role', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',

            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
