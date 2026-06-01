<?php

namespace backend\models;

use common\models\City;
use Yii;

/**
 * This is the model class for table "google_adwords_campaigns".
 *
 * @property int $id
 * @property int $campaign_id
 * @property string $name
 * @property int|null $city_id
 * @property int|null $category_id
 * @property integer $countConversions
 * @property float $costConversions
 *
 * @property City $city
 */
class GoogleAdwordsCampaigns extends \yii\db\ActiveRecord
{
    public $countConversions;
    public $costConversions;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'google_adwords_campaigns';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['campaign_id', 'name'], 'required'],
            [['campaign_id', 'city_id', 'category_id', 'countConversions'], 'integer'],
            [['costConversions'], 'number'],
            [['name'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'campaign_id' => 'Campaign ID',
            'name' => 'Name',
            'city_id' => 'City ID',
            'category_id' => 'Category ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }
}
