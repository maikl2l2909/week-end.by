<?php
/**
 * @var $model Business
 */
use account\assets\AccountAsset;
use common\models\Business;

$this->registerCssFile(appendTimestamp('/css/_card-horizontal.css'), [
    'depends' => AccountAsset::class
]);
?>
<div class="col-sm-6 col-md-4 card-advertisement">
        <div class="thumbnail">
            <div class="block-content" >
                <div class="col-md-4 col-xs-5 property-photo" style='background-image: url("<?=isset($model->business->photos[0]) ? $model->business->photos[0]['base_url']. '/' . $model->business->photos[0]['path'] : ''?>")'></div>
                <div class="col-md-8 col-xs-7">
                    <div class="caption">
                        <h3><?=$model->hotel->name?></h3>
                        <p><?php echo strlen($model->hotel->description) >= 240
                                ? substr($model->hotel->description, 0, strpos($model->hotel->description, ' ', 240)) . '...'
                                : $model->hotel->description;
                            ?></p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <a href="#" class="btn btn-success btn-edit" role="button">Редактировать</a>
                </div>
            </div>
        </div>
</div>