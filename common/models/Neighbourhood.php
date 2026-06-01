<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "neighbourhood".
 *
 * @property string $id
 * @property string $name
 * @property integer $city_id
 *
 * @property City $city
 */
class Neighbourhood extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'neighbourhood';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'city_id'], 'required'],
            [['city_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Микрорайон',
            'city_id' => 'ID города',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    public function getCityName()
    {
        $city = $this->city;
        return $city ? $city->name : '';
    }

    /**
     * Получит список всех neighbourhood по городу или пустой массив
     *
     * @param int $city_id
     *
     * @return array
     */
    public static function getAllByCityId($city_id)
    {
        return self::find()
            ->select(['name', 'id'])
            ->where(['city_id' => $city_id])
            ->indexBy('id')
            ->orderBy('name')
            ->column()
            ;
    }
}
