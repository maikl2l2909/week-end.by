<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\LoginForm */

$this->title = Yii::t('frontend', 'Login');
?>
<div class="site-login">
    <h2 style="margin-top: 15px; margin-bottom: 15px">Вход для пользователя <?php echo $userNameSocialNetwork ?? '';?></h2>
    <div class="row">
        <div class="col-sm-6 col-md-6 col-lg-4">
            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <?php echo $form->field($model, 'identity')->label('E-mail от weekend.by') ?>
            <?php echo $form->field($model, 'password')->passwordInput()->label('Пароль от weekend.by') ?>

            <div class="form-group">
                <?php echo Html::submitButton(Yii::t('frontend', 'Login'), ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
            </div>
            <div class="form-group">
                <?php echo Html::a(Yii::t('frontend', 'Need an account? Sign up.'), ['signup']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
