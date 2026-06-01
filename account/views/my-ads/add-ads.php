<?php

use account\assets\AccountAsset;
use yii\helpers\Url;

$this->registerCssFile(appendTimestamp('css/my-ads-index.css'), ['depends' => [AccountAsset::class]]);
$this->registerCssFile(appendTimestamp('/css/add-ads.css'), ['depends' => AccountAsset::class]);
?>

<h1 class="mdc-typography mdc-typography--headline5">Новое объявление</h1>

<div class="categories-ads">
    <?php foreach ($categories as $category): ?>
    <div>
        <a href=<?=Url::to(['my-ads/create', 'category_id' => $category->id]);?>>
            <div class="category">
                <i class="<?= isset($categoryIcons[$category->name_eng]) ? $categoryIcons[$category->name_eng] : 'fa fa-sticky-note'?>"></i>
                <span><?=$category->name; ?></span>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>