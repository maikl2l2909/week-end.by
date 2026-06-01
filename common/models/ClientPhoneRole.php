<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "client_phone_role".
 *
 * @property int $id
 * @property string $name
 *
 * @property ClientPhone[] $clientPhones
 */
class ClientPhoneRole extends \yii\db\ActiveRecord
{
    const INVOICE_ROLE = 1; // счета

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client_phone_role';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientPhones()
    {
        return $this->hasMany(ClientPhone::className(), ['client_phone_role_id' => 'id']);
    }
}
