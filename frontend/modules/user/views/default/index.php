<?php

use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use \yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\base\MultiModel */
/* @var $form yii\widgets\ActiveForm */

//JivositeAccountAsset::register($this);

$this->title = Yii::t('frontend', 'User Settings');
//$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-profile-form">

    <?php $form = ActiveForm::begin(); ?>

    <h2 style="margin-bottom: 20px;"><?php echo Yii::t('frontend', 'Profile settings') ?></h2>

    <?php echo $form->field($categoryUser, 'category_id')->checkboxList(ArrayHelper::map($categories, 'id', 'name'), ['class' => 'profile-check-box-list'])->label(Yii::t('frontend', 'Choose types of business you will work with')); ?>

    <?php echo $form->field($model->getModel('profile'), 'picture')->widget(
        Upload::classname(),
        [
            'url' => ['avatar-upload'],
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
        ]
    )?>

    <?php echo $form->field($model->getModel('profile'), 'firstname')->textInput(['maxlength' => 255]) ?>

    <?php echo $form->field($model->getModel('profile'), 'middlename')->textInput(['maxlength' => 255]) ?>

    <?php echo $form->field($model->getModel('profile'), 'lastname')->textInput(['maxlength' => 255]) ?>

    <?php echo $form->field($model->getModel('profile'), 'locale')->dropDownlist(Yii::$app->params['availableLocales']) ?>

    <?php echo $form->field($model->getModel('profile'), 'gender')->dropDownlist([
        \common\models\UserProfile::GENDER_FEMALE => Yii::t('frontend', 'Female'),
        \common\models\UserProfile::GENDER_MALE => Yii::t('frontend', 'Male')
    ], ['prompt' => '']) ?>

    <h2><?php echo Yii::t('frontend', 'Account Settings') ?></h2>

    <?php echo $form->field($model->getModel('account'), 'username') ?>

    <?php echo $form->field($model->getModel('account'), 'email') ?>
    
    <?php echo $form->field($model->getModel('account'), 'phone')/*->widget(\yii\widgets\MaskedInput::class, [
        'mask' => \common\validators\DefaultMaskedInputValidator::MASK,
    ])*/; ?>

    <?php echo $form->field($model->getModel('account'), 'password')->passwordInput() ?>

    <?php echo $form->field($model->getModel('account'), 'password_confirm')->passwordInput() ?>

    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
