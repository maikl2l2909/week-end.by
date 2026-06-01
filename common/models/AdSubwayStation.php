<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "ad_subway_station".
 *
 * @property int $ad_id
 * @property int $subway_station_id
 *
 * @property Business $ad
 * @property MetroStation $subwayStation
 */
class AdSubwayStation extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ad_subway_station';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ad_id', 'subway_station_id'], 'required'],
            [['ad_id', 'subway_station_id'], 'integer'],
            [['ad_id', 'subway_station_id'], 'unique', 'targetAttribute' => ['ad_id', 'subway_station_id']],
            [['ad_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['ad_id' => 'id']],
            [['subway_station_id'], 'exist', 'skipOnError' => true, 'targetClass' => MetroStation::className(), 'targetAttribute' => ['subway_station_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ad_id' => Yii::t('common', 'Ad ID'),
            'subway_station_id' => Yii::t('common', 'Subway Station ID'),
        ];
    }

    /**
     * Gets query for [[Ad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAd()
    {
        return $this->hasOne(Business::className(), ['id' => 'ad_id']);
    }

    /**
     * Gets query for [[SubwayStation]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubwayStation()
    {
        return $this->hasOne(MetroStation::className(), ['id' => 'subway_station_id']);
    }
}
