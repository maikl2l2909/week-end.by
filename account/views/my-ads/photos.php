<?php

use account\assets\AccountAsset;
use common\models\Business;
use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $ad Business */

$this->title = Yii::t('account', 'Photos');

$this->params['businessName'] = 'Название бизнеса';
$this->params['businessAddress'] = 'Адрес бизнеса';

$this->registerCssFile(appendTimestamp('/css/my-ads--photos.css'), ['depends' => AccountAsset::class]);
?>
<div class="mdc-layout-grid__inner">
    <div class="mdc-layout-grid__cell--span-12">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($ad, 'photos')
            ->widget(Upload::class, [
                'url' => ['file-storage/upload'],
                'sortable' => true,
                'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
                'maxFileSize' => 10000000, // 10 MiB
                'maxNumberOfFiles' => 30
            ])
            ->label(false);
        ?>

        <?= Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'mdc-button mdc-button--unelevated']) ?>

        <?php ActiveForm::end(); ?>
    </div>
</div>

