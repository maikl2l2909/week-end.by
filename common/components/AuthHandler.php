<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 20.11.2019
 * Time: 14:52
 */

namespace common\components;


use common\models\Auth;
use common\models\User;
use yii\authclient\ClientInterface;
use kotchuprik\authclient\Odnoklassniki;
use yii\authclient\clients\Yandex;
use yii\helpers\ArrayHelper;
use Yii;

class AuthHandler
{
    private $client;

    public function __construct(ClientInterface $client)
    {
        $this->client = $client;
    }

    public function handle()
    {
       $attributes = $this->client->getUserAttributes();
       $email = ArrayHelper::getValue($attributes, 'email');
       $id = ArrayHelper::getValue($attributes, 'id');

        switch ($this->client) {
            case $this->client instanceof Odnoklassniki:
                $id = ArrayHelper::getValue($attributes, 'uid');
                break;
            case $this->client instanceof Yandex:
                $email = ArrayHelper::getValue($attributes, 'default_email');
        }

       $auth = Auth::find()->where([
           'source' => $this->client->getId(),
           'source_id' => $id,
       ])->one();

        if (Yii::$app->user->isGuest) {
            if ($auth) { // авторизация
                $user = $auth->user;
                Yii::$app->user->login($user);
                return true;
            } else { // регистрация
                if (isset($email) && User::find()->where(['email' => $email])->exists()) { // привязка соц. сети к пользователя по e-mail
                    $user = User::find()->where(['email' => $email])->one();
                    $auth = new Auth([
                        'user_id' => $user->id,
                        'source' => $this->client->getId(),
                        'source_id' => (string)$id,
                    ]);
                    $auth->save();
                    Yii::$app->user->login($user);
                    return true;
                } else { // если нет e-mail
                    return false;
                }
            }
        } else { // Пользователь уже зарегистрирован
            if (!$auth) { // добавляем внешний сервис аутентификации
                $auth = new Auth([
                    'user_id' => Yii::$app->user->id,
                    'source' => $this->client->getId(),
                    'source_id' => $attributes['id'],
                ]);
                $auth->save();
            }
        }
    }
}