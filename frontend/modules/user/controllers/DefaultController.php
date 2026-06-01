<?php

namespace frontend\modules\user\controllers;

use common\base\MultiModel;
use common\models\Category;
use common\models\CategoryUser;
use common\models\FileStorageItem;
use common\models\UserProfile;
use frontend\modules\user\models\AccountForm;
use Intervention\Image\ImageManagerStatic;
use trntv\filekit\actions\DeleteAction;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\helpers\FileHelper;
use \yii\helpers\ArrayHelper;

class DefaultController extends Controller
{
    /**
     * @return array
     */
    public function actions()
    {
        return [
            'avatar-upload' => [
                'class' => UploadAction::className(),
                'deleteRoute' => 'avatar-delete',
                'on afterSave' => function ($event) {
                    /* @var $file \League\Flysystem\File */
                    $file = $event->file;
                    $img = ImageManagerStatic::make($file->read())->fit(215, 215);
                    $file->put($img->encode());
                }
            ],
            'avatar-delete' => [
                'class' => DeleteAction::className()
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
                        'allow' => true,
                        'roles' => ['@']
                    ]
                ]
            ]
        ];
    }

    /**
     * @return string|\yii\web\Response
     */
    public function actionIndex()
    {
        $accountForm = new AccountForm();
        $accountForm->setUser(Yii::$app->user->identity);

        $model = new MultiModel([
            'models' => [
                'account' => $accountForm,
                'profile' => Yii::$app->user->identity->userProfile
            ]
        ]);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            // сохранение и редактирование выбранных категорий для работы
           $categoryList = Yii::$app->request->post('CategoryUser')['category_id'];
           $categoriesUser = CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->all();

           if(!empty($categoryList)) {

               foreach ($categoriesUser as $categoryUser) {

                   if(!in_array($categoryUser->category_id, $categoryList)) {
                       $categoryUser->delete();
                   }
               }

               foreach ($categoryList as $category) {
                   if(!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => $category])->one()) {
                       $categoryUser = new CategoryUser();
                       $categoryUser->user_id = Yii::$app->user->id;
                       $categoryUser->category_id = $category;
                       $categoryUser->save();
                   }
               }
           } else {
               foreach ($categoriesUser as $categoryUser) {
                   $categoryUser->delete();
               }
           }


            $categoryPath = 'avatar';
            $this->saveAvatarPhoto($model->getModel('profile')->user_id, $categoryPath);
            $locale = $model->getModel('profile')->locale;
            Yii::$app->session->setFlash('forceUpdateLocale');
            Yii::$app->session->setFlash('alert', [
                'options' => ['class'=>'alert-success'],
                'body' => Yii::t('frontend', 'Your account has been successfully saved', [], $locale)
            ]);
            return $this->refresh();
        }
        // возможность работы с стоматологиями и усадьбами предоставляем менеджерам и выше
        if ( Yii::$app->user->can('manager')) {
            $categories = Category::find()->all();
        } else {
            $categories = Category::find()
                ->andWhere([
                    'not in',
                    'name_eng',
                    [
                        'stomatology',
                        'homestead',
                        'cafe',
                        'restorany',
                    ]
                ])
                ->andWhere(['status' => STATUS_ACTIVE])
                ->all();
        }

        $categoryUser = new CategoryUser();
        $categoriesUser = CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->all();
        $categoryUser->category_id = ArrayHelper::map($categoriesUser, 'id', 'category_id');

        return $this->render('index', ['model'=>$model , 'categoryUser' => $categoryUser, 'categories' => $categories]);
    }

    //Сохраняет аватар пользователя в папку avatar с соотетствующим user_id
    public function saveAvatarPhoto($userID, $categoryPath) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source') . '/' . $categoryPath . '/' . $userID;
        $user = UserProfile::find()->where(['user_id' => $userID])->one();
        //Фото есть в БД
        if(!is_null($user->avatar_path)) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            $oldPathPhoto = Yii::getAlias('@storage/web/source') . '/' . $user->avatar_path;
            if (file_exists($oldPathPhoto)) {
                $photoPath = explode(DIRECTORY_SEPARATOR, $user->avatar_path);
                //Копируем фотографии из временной папки 1 в папку с id пользователя
                if (($photoPath['0'] == '1') || ($photoPath['0'] == $userID)) {
                    //чистим папку с аватаром, от старого фото, т.к. аватар один
                    $this->cleanDir($newPathDir);
                    $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                    //Изменяем записи в БД об изображениии
                    if($copyStatus) {
                        $oldPath = $user->avatar_path;
                        $user->picture['path'] = $user->avatar_path = $categoryPath . '/' . $userID . '/' . $photoPath['1'];
                        $user->save();
                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                        $fileStorageItem->path = $categoryPath . '/' . $userID . '/' . $photoPath['1'];
                        $fileStorageItem->save();
                    }
                }
            }
            //Удаляем пустую папку из старого места хранения, кроме временной папки '1' (id пользователя)
            if ( $userID != '1' ) {
                $oldDirectory = Yii::getAlias('@storage/web/source') . '/' . $userID;
                if (file_exists($oldDirectory)) {
                    FileHelper::removeDirectory($oldDirectory);
                }
            }
        } else {
            //Если в БД нет фото, удаляем пустую папку (id пользователя)
            if (file_exists($newPathDir)) {
                FileHelper::removeDirectory($newPathDir);
            }
        }
    }

    //Функция очистки директории
    public function cleanDir($dir) {
        $files = glob($dir."/*");
        $c = count($files);
        if ($c > 0) {
            foreach ($files as $file) {
                if (file_exists($file)) {
                    unlink($file);
                }
            }
        }
    }
}
