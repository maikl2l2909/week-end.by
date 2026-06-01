<?php

use yii\widgets\ActiveForm;

?>
<div class="property-search">
    <?php $form = ActiveForm::begin([
        'id' => 'HomesteadSearchForm',
        'method' => 'get',
    ]) ?>

    <?php echo $form->field($model, 'name'); ?>

    <?php ActiveForm::end(); ?>
</div>