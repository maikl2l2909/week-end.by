<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Menu */

$this->title = Yii::t('frontend', 'Create Menu');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Menu'), 'url' => ['index',
    'place_id' => Yii::$app->request->get('place_id'),
]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="menu-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
