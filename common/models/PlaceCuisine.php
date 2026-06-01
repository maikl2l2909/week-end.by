<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "place_cuisine".
 *
 * @property integer $place_id
 * @property integer $cuisine_id
 *
 * @property Cuisine $cuisine
 * @property Place $place
 */
class PlaceCuisine extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'place_cuisine';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['place_id', 'cuisine_id'], 'required'],
            [['place_id', 'cuisine_id'], 'integer'],
            [['cuisine_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cuisine::className(), 'targetAttribute' => ['cuisine_id' => 'id']],
            [['place_id'], 'exist', 'skipOnError' => true, 'targetClass' => Place::className(), 'targetAttribute' => ['place_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'place_id' => Yii::t('app', 'Place ID'),
            'cuisine_id' => Yii::t('app', 'Cuisine ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCuisine()
    {
        return $this->hasOne(Cuisine::className(), ['id' => 'cuisine_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlace()
    {
        return $this->hasOne(Place::className(), ['id' => 'place_id']);
    }
}
