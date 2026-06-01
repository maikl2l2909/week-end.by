<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ClientPhoneRole */

$this->title = 'Create Client Phone Role';
$this->params['breadcrumbs'][] = ['label' => 'Client Phone Roles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-phone-role-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
