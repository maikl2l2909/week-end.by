<?php
use backend\assets\BackendAsset;
use common\assets\GoogleAnalyticsAsset;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use common\assets\YandexMetricaAsset;

/* @var $this \yii\web\View */
/* @var $content string */

$bundle = BackendAsset::register($this);

$this->params['body-class'] = array_key_exists('body-class', $this->params) ?
    $this->params['body-class']
    : null; ?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?php echo Yii::$app->language ?>">
<head>
    <!-- Google Analytics counter -->
    <?php GoogleAnalyticsAsset::register($this); ?>
    <!-- /Google Analytics counter -->
    <!-- Yandex.Metrika counter -->
    <?php YandexMetricaAsset::register($this); ?>
    <noscript><div><img src="https://mc.yandex.ru/watch/54837787" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
    <meta charset="<?php echo Yii::$app->charset ?>">
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

    <?php echo Html::csrfMetaTags() ?>
    <title><?php echo Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<?php echo Html::beginTag('body', [
    'class' => implode(' ', [
        ArrayHelper::getValue($this->params, 'body-class'),
        Yii::$app->keyStorage->get('backend.theme-skin', 'skin-blue'),
        Yii::$app->keyStorage->get('backend.layout-fixed') ? 'fixed' : null,
        Yii::$app->keyStorage->get('backend.layout-boxed') ? 'layout-boxed' : null,
        Yii::$app->keyStorage->get('backend.layout-collapsed-sidebar') ? 'sidebar-collapse' : null,
        isset($_COOKIE['menu']) && $_COOKIE['menu']=='close' ? 'sidebar-collapse' : '',
    ])
])?>

    <?php $this->beginBody() ?>
        <?php echo $content ?>
    <?php $this->endBody() ?>

<?php echo Html::endTag('body') ?>
</html>
<?php $this->endPage() ?>
