<div class="mdc-card horizontal-card">
    <a href="<?= \yii\helpers\Url::toRoute(['view', 'modelClass' => $model::className() ,'id' => $model->id]) ?>">
        <div class="mdc-card__primary-action horizontal-card__primary-action mdc-ripple-upgraded" >
            <?php $backgroundImageURL = isset($model->business->photos[0])
                ? $model->business->photos[0]['base_url']. '/' . $model->business->photos[0]['path']
                : '' ?>
            <div class="mdc-card__media mdc-card__media--square horizontal-card__media"
                 style="background-image: url('<?= $backgroundImageURL ?>')"></div>
            <div class="horizontal-card__primary">
                <h3 class="horizontal-card__title mdc-typography mdc-typography--headline6"><?= $model->address ?></h3>
                <h4 class="horizontal-card__subtitle mdc-typography mdc-typography--subtitle2"></h4>
            </div>
        </div>
    </a>
    <div class="mdc-card__actions">
        <div class="mdc-card__action-buttons">
            <a href="#" class="mdc-button mdc-card__action mdc-card__action--button mdc-ripple-upgraded" role="button">Редактировать</a>
        </div>
    </div>
</div>