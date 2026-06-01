<?php

use common\models\Business;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $model Business */
?>
<div class="mdc-card horizontal-card">

        <div class="mdc-card__primary-action horizontal-card__primary-action mdc-ripple-upgraded" >
            <a href="<?= Url::to(['view', 'adID' => $model->id]) ?>"></a>
            <?php $backgroundImageURL = isset($model->photos[0])
                ? $model->photos[0]['base_url'] . '/' . $model->photos[0]['path']
                : '' ?>
            <div class="mdc-card__media mdc-card__media--square horizontal-card__media"
                 style="background-image: url('<?= $backgroundImageURL ?>')"></div>
            <div class="horizontal-card__primary">
                <h3 class="horizontal-card__title mdc-typography mdc-typography--headline6"><?= $model->place->name ?></h3>
                <h4 class="horizontal-card__subtitle mdc-typography mdc-typography--subtitle2" style="<?= $model->status == STATUS_ACTIVE ? 'color:lightgreen' : '' ?>"><?= $model->status == STATUS_ACTIVE ? 'Активно' : 'Неактивно'; ?></h4>
                <div class="statistics-info">
                    <span>
                        <i class="material-icons mdc-icon-button__icon mdc-icon-button__icon--on">remove_red_eye</i>
                        <?= $model->getMetricViews()->count() ?>
                    </span>
                        <span>
                        <i class="material-icons mdc-icon-button__icon mdc-icon-button__icon--on">favorite</i>
                            <?= $model->favorite_counter ?>
                        </span>
                        <span>
                        <i class="material-icons mdc-icon-button__icon mdc-icon-button__icon--on">phone_callback</i>
                            <?= $model->getMetricClicks()->count() ?>
                    </span>
                </div>
            </div>
        </div>
    <div class="mdc-card__actions">
        <div class="mdc-card__action-buttons">
            <?= Html::a(Yii::t('frontend', 'Update'), ['update', 'adID' => $model->id], ['class' => 'mdc-button mdc-card__action mdc-card__action--button mdc-ripple-upgraded']) ?>
            <a href="<?php echo Url::to(['my-ads/photos', 'adID' => $model->id]) ?>"
               class="mdc-button mdc-card__action mdc-card__action--button mdc-ripple-upgraded"
               role="button">Фото</a>
        </div>
    </div>
</div>