<?php

namespace frontend\modules\user\controllers;

use cheatsheet\Time;
use common\commands\SendEmailCommand;
use common\components\AuthHandler;
use common\models\Auth;
use common\models\Business;
use common\models\Category;
use common\models\Client;
use common\models\User;
use common\models\UserProfile;
use common\models\UserToken;
use frontend\modules\user\models\LoginForm;
use frontend\modules\user\models\PasswordResetRequestForm;
use frontend\modules\user\models\ResetPasswordForm;
use frontend\modules\user\models\SignupForm;
use Yii;
use yii\authclient\clients\Facebook;
use yii\authclient\clients\Google;
use yii\authclient\clients\VKontakte;
use kotchuprik\authclient\Odnoklassniki;
use yii\authclient\clients\Yandex;
use yii\base\Exception;
use yii\base\InvalidParamException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;

/**
 * Class SignInController
 * @package frontend\modules\user\controllers
 * @author Eugene Terentev <eugene@terentev.net>
 */
class SignInController extends \yii\web\Controller
{

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'oauth' => [
                'class' => 'yii\authclient\AuthAction',
                'successUrl' => '/user/default/index',
                // 'successCallback' => [$this, 'successOAuthCallback'],
                'successCallback' => [$this, 'onAuthLoginSuccess'],
            ],
            'oauthsignup' => [
                'class' => 'yii\authclient\AuthAction',
                'successUrl' => '/user/default/index',
                'successCallback' => [$this, 'onAuthSignUpSuccess']
            ]
        ];
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => [
                            'signup', 'login', 'request-password-reset', 'reset-password', 'oauth', 'activation', 'continue-authorization', 'oauthsignup', 'continue-sign-up'
                        ],
                        'allow' => true,
                        'roles' => ['?']
                    ],
                    [
                        'actions' => [
                            'signup', 'login', 'request-password-reset', 'reset-password', 'oauth', 'activation'
                        ],
                        'allow' => false,
                        'roles' => ['@'],
                        'denyCallback' => function () {
                            return Yii::$app->controller->redirect(['/user/default/index']);
                        }
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ]
                ]
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post']
                ]
            ]
        ];
    }

    /**
     * @return array|string|Response
     */
    public function actionLogin($flagCreate = false)
    {
        $model = new LoginForm();
        if (Yii::$app->request->isAjax) {
            $model->load($_POST);
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post()) && $model->login()) {

            $flagCreate ? $path = '/my-ads/create' : $path = '';

            // Редирект в account приложение
            return Yii::$app->getResponse()->redirect(Yii::$app->urlManagerAccount->createUrl(['/' . $path]));
        } else {
            return $this->render('login', [
                'model' => $model,
                'flagCreate' => $flagCreate
            ]);
        }
    }

    /**
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    /**
     * @return string|Response
     */
    public function actionSignup($flagCreate = false)
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user) {
                if ($model->shouldBeActivated()) {
                    Yii::$app->getSession()->setFlash('alert', [
                        'body' => Yii::t(
                            'frontend',
                            'Your account has been successfully created. Check your email for further instructions.'
                        ),
                        'options' => ['class'=>'alert-success']
                    ]);
                } else {
                    Yii::$app->getUser()->login($user, $model->rememberMe ? Time::SECONDS_IN_A_MONTH : 0);
                    // Редиректим в кабинет
                    Yii::$app->controller->redirect(['/user/default/index']);
                }

                $flagCreate ? $path = '/my-ads/create' : $path = '';

                return $this->redirect(Yii::$app->urlManagerAccount->createUrl(['/' . $path]));
            }
        }

        return $this->render('signup', [
            'model' => $model
        ]);
    }

    public function actionActivation($token)
    {
        $token = UserToken::find()
            ->byType(UserToken::TYPE_ACTIVATION)
            ->byToken($token)
            ->notExpired()
            ->one();

        if (!$token) {
            throw new BadRequestHttpException;
        }

        $user = $token->user;
        $user->updateAttributes([
            'status' => User::STATUS_ACTIVE
        ]);
        $token->delete();
        Yii::$app->getUser()->login($user);
        Yii::$app->getSession()->setFlash('alert', [
            'body' => Yii::t('frontend', 'Your account has been successfully activated.'),
            'options' => ['class'=>'alert-success']
        ]);

        return $this->goHome();
    }

    /**
     * @return string|Response
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'=>Yii::t('frontend', 'Check your email for further instructions.'),
                    'options'=>['class'=>'alert-success']
                ]);

                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'=>Yii::t('frontend', 'Sorry, we are unable to reset password for email provided.'),
                    'options'=>['class'=>'alert-danger']
                ]);
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * @param $token
     * @return string|Response
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            Yii::$app->getSession()->setFlash('alert', [
                'body'=> Yii::t('frontend', 'You can not re-use this link to reset your password!') . '<br>' .
                    Yii::t('frontend', 'If you want to reset the password again, create a new request!'),
                'options'=>['class'=>'alert-success']
            ]);
            return $this->redirect('/user/sign-in/login');
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->getSession()->setFlash('alert', [
                'body'=> Yii::t('frontend', 'New password was saved.'),
                'options'=>['class'=>'alert-success']
            ]);
            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /*
     * @param $client \yii\authclient\BaseClient
     * @return bool
     * @throws Exception
     *

Не используется
    public function successOAuthCallback($client)
    {
        // use BaseClient::normalizeUserAttributeMap to provide consistency for user attribute`s names
        $attributes = $client->getUserAttributes();
        $user = User::find()->where([
                'oauth_client'=>$client->getName(),
                'oauth_client_user_id'=>ArrayHelper::getValue($attributes, 'id')
            ])
            ->one();
        if (!$user) {
            $user = new User();
            $user->scenario = 'oauth_create';
            $user->username = ArrayHelper::getValue($attributes, 'login');
            $user->email = ArrayHelper::getValue($attributes, 'email');
            $user->oauth_client = $client->getName();
            $user->oauth_client_user_id = ArrayHelper::getValue($attributes, 'id');
            $password = Yii::$app->security->generateRandomString(8);
            $user->setPassword($password);
            if ($user->save()) {
                $profileData = [];
                if ($client->getName() === 'facebook') {
                    $profileData['firstname'] = ArrayHelper::getValue($attributes, 'first_name');
                    $profileData['lastname'] = ArrayHelper::getValue($attributes, 'last_name');
                }
                $user->afterSignup($profileData);
                $sentSuccess = Yii::$app->commandBus->handle(new SendEmailCommand([
                    'view' => 'oauth_welcome',
                    'params' => ['user'=>$user, 'password'=>$password],
                    'subject' => Yii::t('frontend', '{app-name} | Your login information', ['app-name'=>Yii::$app->name]),
                    'to' => $user->email
                ]));
                if ($sentSuccess) {
                    Yii::$app->session->setFlash(
                        'alert',
                        [
                            'options'=>['class'=>'alert-success'],
                            'body'=>Yii::t('frontend', 'Welcome to {app-name}. Email with your login information was sent to your email.', [
                                'app-name'=>Yii::$app->name
                            ])
                        ]
                    );
                }

            } else {
                // We already have a user with this email. Do what you want in such case
                if ($user->email && User::find()->where(['email'=>$user->email])->count()) {
                    Yii::$app->session->setFlash(
                        'alert',
                        [
                            'options'=>['class'=>'alert-danger'],
                            'body'=>Yii::t('frontend', 'We already have a user with email {email}', [
                                'email'=>$user->email
                            ])
                        ]
                    );
                } else {
                    Yii::$app->session->setFlash(
                        'alert',
                        [
                            'options'=>['class'=>'alert-danger'],
                            'body'=>Yii::t('frontend', 'Error while oauth process.')
                        ]
                    );
                }

            };
        }
        if (Yii::$app->user->login($user, 3600 * 24 * 30)) {
            return true;
        } else {
            throw new Exception('OAuth error');
        }
    }
*/

    public function actionContinueAuthorization($source, $source_id, $userNameSocialNetwork)
    {
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $auth = new Auth([
                'user_id'   => $model->getUser()->id,
                'source'    => $source,
                'source_id' => (string)$source_id
            ]);
            $auth->save();
            $this->redirect('/user/default');
        }else{
            return $this->render('continueAuthorization',[
                'model' => $model,
                'userNameSocialNetwork' => $userNameSocialNetwork,
            ]);
        }
    }

    public function actionContinueSignUp($source, $source_id, $username, $email = '')
    {
        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user) {
                $auth = new Auth([
                   'user_id' => $user->id,
                   'source' => $source,
                   'source_id' => $source_id,
                ]);
                if($auth->save()) {
                    Yii::$app->user->login($user);
                    return $this->goHome();
                }
            }
        } else {
            $model->password = Yii::$app->security->generateRandomString(6);
            $model->username = $username;
            $model->email = $email;
        }

        return $this->render('continueSignUp',[
            'model' => $model
        ]);
    }

    public function onAuthSignUpSuccess($client)
    {
        if ((new AuthHandler($client))->handle() == false) {
            $attributes = $client->getUserAttributes();
            $email = ArrayHelper::getValue($attributes, 'email');
            $id = ArrayHelper::getValue($attributes, 'id');
            $source = $client->getId();
            $source_id = $id;

            switch ($client) {
                case $client instanceof Google:
                    $nickname = ArrayHelper::getValue($attributes, 'name');
                    $email = ArrayHelper::getValue($attributes, 'email');
                    break;
                case $client instanceof Facebook:
                    $nickname = ArrayHelper::getValue($attributes, 'name');
                    break;
                case $client instanceof VKontakte:
                    $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                    break;
                case $client instanceof Odnoklassniki:
                    $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                    $source_id = ArrayHelper::getValue($attributes, 'uid');
                    break;
                case $client instanceof Yandex:
                    $nickname = ArrayHelper::getValue($attributes, 'real_name');
                    $email = ArrayHelper::getValue($attributes, 'default_email');
            }

            return $this->redirect(['/user/sign-in/continue-sign-up',
                'source' => $source,
                'source_id' => $source_id,
                'username' => $nickname,
                'email' => $email
            ]);

        }

    }

    public function onAuthLoginSuccess($client)
    {
        if((new AuthHandler($client))->handle() == false) {
            $attributes = $client->getUserAttributes();
            $source = $client->getId();
            $source_id = ArrayHelper::getValue($attributes, 'id');
            switch ($client) {
                case $client instanceof Odnoklassniki:
                    $source_id = ArrayHelper::getValue($attributes, 'uid');
                    break;
            }

            $firstName = $attributes['first_name'] ?? $attributes['given_name'];
            $lastName = $attributes['last_name'] ?? (isset($attributes['family_name']) ? $attributes['family_name'] : '');

            return $this->redirect(['/user/sign-in/continue-authorization',
                'source' => $source,
                'source_id' => $source_id,
                'userNameSocialNetwork' => $firstName . ' ' . $lastName,
            ]);
        }
    }
}
