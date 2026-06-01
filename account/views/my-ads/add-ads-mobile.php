<?php

use account\assets\AccountAsset;
use yii\helpers\Url;
use account\widgets\MenuWidget;

$this->registerCssFile(appendTimestamp('css/my-ads-index.css'), ['depends' => [AccountAsset::class]]);
$this->registerCssFile(appendTimestamp('/css/add-ads.css'), ['depends' => AccountAsset::class]);
?>

<h1 class="mdc-typography mdc-typography--headline5">Новое объявление</h1>

<?= MenuWidget::widget([
    'categoryIcons' => $categoryIcons,
]);