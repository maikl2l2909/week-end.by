<?php
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\SignupForm */

$this->registerCssFile(appendTimestamp('/css/authorization.css'), [
    'depends' => \frontend\assets\FrontendAsset::class
]);

$this->title = Yii::t('frontend', 'Signup');
//$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>
<div class="signup mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card mb-2">
                    <div class="card-body">
                        <h1 class="text-muted text-center"><?php echo Html::encode($this->title) ?></h1>
                        <?= $form->errorSummary($model) ?>
                        <?= $form->field($model, 'username') ?>
                        <?= $form->field($model, 'email') ?>
                        <?= $form->field($model, 'phone') ?>
                        <?= $form->field($model, 'password')->passwordInput() ?>
                        <?= $form->field($model, 'reCaptcha')
                            ->widget(\himiklab\yii2\recaptcha\ReCaptcha::class, [
                                'size' => \himiklab\yii2\recaptcha\ReCaptcha::SIZE_INVISIBLE,
                            ])
                            ->label(false);
                        ?>
                        <?php echo $form->field($model, 'rememberMe')->checkbox()->hiddenInput()->label(false); ?>

                        <div class="form-group">
                            <?php echo Html::submitButton(Yii::t('frontend', 'Signup'), ['class' => 'btn btn-primary btn-lg btn-block', 'name' => 'signup-button']) ?>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="text-muted text-center"><?php echo Yii::t('frontend', 'Sign up with')  ?></h4>

                        <?php $authAuthChoice = yii\authclient\widgets\AuthChoice::begin([
                            'baseAuthUrl' => ['/user/sign-in/oauthsignup'],
                            'popupMode' => false,
                            'autoRender' => false,
                        ]) ?>
                        <ul class="auth-clients">
                            <?php foreach ($authAuthChoice->getClients() as $client): ?>
                                <?php if ($client->name == 'odnoklassniki') { ?>
                                    <li class="list-inline-item"><?= Html::a('<span class="auth-icon ' . $client->name . '" style="background: url(/img/odnoklassniki.ico) no-repeat;"></span>', ['/user/sign-in/oauthsignup', 'authclient' => $client->name,], ['class' => "auth-link  "])?></li>
                                <?php } else { ?>
                                    <li class="list-inline-item"><?= Html::a( '<span class="auth-icon ' . $client->name . '"></span>', ['/user/sign-in/oauthsignup', 'authclient'=> $client->name,], ['class' => "auth-link  "]) ?></li>
                                <?php }?>
                            <?php endforeach;?>
                        </ul>
                        <?php yii\authclient\widgets\AuthChoice::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>
