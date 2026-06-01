<?php

/**
 * @var yii\web\View $this
 * @var common\models\Business $model
 */
$this->title = Yii::t('backend', 'Update {modelClass}: ', [
        'modelClass' => 'Ad',
    ]) . ' ' . $model->id;

$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Ads'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

?>

<?php echo $this->render('_form', [
    'model' => $model,
    'categories' => $categories,
    'cities' => $cities,
]) ?>
