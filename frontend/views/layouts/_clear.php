<?php

use common\assets\GoogleAnalyticsAsset;
use common\assets\YandexMetricaAsset;
use yii\helpers\Html;
/* @var $this \yii\web\View */
/* @var $content string */

\frontend\assets\FrontendAsset::register($this);
?>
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
    <meta charset="<?php echo Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="0fb6db296e175e05" />
    <title><?php echo Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <?php echo Html::csrfMetaTags() ?>
</head>
<body>
<?php $this->beginBody() ?>
    <?php echo $content ?>
<?php $this->endBody() ?>
<script id="dsq-count-scr" src="//weekend-by.disqus.com/count.js" async></script>
</body>
</html>
<?php $this->endPage() ?>
