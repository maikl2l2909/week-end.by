<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\SignupForm */

$this->title = Yii::t('frontend', 'Signup');
?>
<div class="site-signup">
    <h1><?php echo Html::encode($this->title) ?> через социальную сеть</h1>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
            <?php echo $form->field($model, 'username') ?>
            <?php echo $form->field($model, 'email') ?>
            <?php echo $form->field($model, 'phone') ?>
            <?php echo $form->field($model, 'password')->passwordInput()->hiddenInput()->label(false) ?>

            <?= $form->field($model, 'reCaptcha')
                ->widget(\himiklab\yii2\recaptcha\ReCaptcha::class, [
                    'size' => \himiklab\yii2\recaptcha\ReCaptcha::SIZE_INVISIBLE,
                ])
                ->label(false);
            ?>

            <div class="form-group">
                <?php echo Html::submitButton(Yii::t('frontend', 'Signup'), ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
