<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "client".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $company_name
 * @property string $secondname
 * @property string $lastname
 * @property string $email
 * @property string $comments
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $birthday
 *
 * @property User $user
 * @property Place[] $places
 * @property ClientPhone[] $clientPhones
 */
class Client extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'client';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['comments', 'birthday'], 'string'],
            [['company_name', 'secondname', 'lastname', 'email'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'Client ID'),
            'user_id' => Yii::t('common', 'User ID'),
            'company_name' => Yii::t('common', 'Company Name'),
            'secondname' => Yii::t('common', 'Secondname'),
            'lastname' => Yii::t('common', 'Lastname'),
            'email' => Yii::t('common', 'Email'),
            'comments' => Yii::t('common', 'Comment'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'birthday' => 'Дата рождения',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlaces()
    {
        return $this->hasMany(Place::className(), ['client_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientPhones()
    {
        return $this->hasMany(ClientPhone::class, ['client_id' => 'id']);
    }
}
