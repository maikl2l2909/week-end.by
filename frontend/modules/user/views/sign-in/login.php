<?php
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\LoginForm */

$this->registerCssFile(appendTimestamp('/css/authorization.css'), [
        'depends' => \frontend\assets\FrontendAsset::class
]);

$this->title = Yii::t('frontend', 'Login');
//$this->params['breadcrumbs'][] = $this->title;
?>

<div class="login-box">
    <div class="login-logo">
        <?php echo Html::encode($this->title) ?>
    </div><!-- /.login-logo -->

    <div class="card">
        <div class="card-body login-card-body">

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <?php echo $form->errorSummary($model) ?>
            <?php echo $form->field($model, 'identity', [
                'inputTemplate' => '<div class="input-group">
                    {input}
                    <div class="input-group-append"><span class="input-group-text"><span class="fas fa-user"></span></span></div>
                </div>',
            ])->label('E-mail') ?>
            <?php echo $form->field($model, 'password', [
                'inputTemplate' => '<div class="input-group">
                    {input}
                    <div class="input-group-append"><span class="input-group-text"><span class="fas fa-lock"></span></span></div>
                </div>',
            ])->passwordInput() ?>
            <?php echo $form->field($model, 'rememberMe')->checkbox() ?>

            <?php echo Html::submitButton(Yii::t('backend', 'Sign In'). ' <span class="fas fa-arrow-right fa-sm"></span>', [
                'class' => 'btn btn-primary btn-block',
                'name' => 'login-button'
            ]) ?>
            <div class="form-group">
                <?php echo Html::a(Yii::t('frontend', 'Need an account? Sign up.'), ['signup', 'flagCreate' => $flagCreate]) ?>
            </div>

            <div style="color:#999;margin:1em 0">
                <?php echo Yii::t('frontend', 'If you forgot your password you can reset it <a href="{link}">here</a>', [
                    'link'=>yii\helpers\Url::to(['sign-in/request-password-reset'])
                ]) ?>
            </div>

            <h2><?php echo Yii::t('frontend', 'Log in with')  ?>:</h2>
            <div class="form-group">
                <?php $authAuthChoice = yii\authclient\widgets\AuthChoice::begin([
                    'baseAuthUrl' => ['/user/sign-in/oauth'],
                    'popupMode' => false,
                    'autoRender' => false,
                ]) ?>
                <ul class="auth-clients">
                    <?php foreach ($authAuthChoice->getClients() as $client): ?>
                        <?php
                        if ($client->name == 'odnoklassniki') { ?>
                            <li><?= Html::a( '<span class="auth-icon ' . $client->name . '" style="background: url(/img/odnoklassniki.ico) no-repeat;"></span>', ['/user/sign-in/oauth', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                        <?php } else { ?>
                            <li><?= Html::a( '<span class="auth-icon ' . $client->name . '"></span>', ['/user/sign-in/oauth', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                        <?php }?>
                    <?php endforeach; ?>
                </ul>
                <?php yii\authclient\widgets\AuthChoice::end()?>
            </div>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>
