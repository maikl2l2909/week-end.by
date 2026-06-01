<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "exchange_rates_daily".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property float $value
 */
class ExchangeRatesDaily extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exchange_rates_daily';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'name', 'value'], 'required'],
            [['value'], 'number'],
            [['code'], 'string', 'max' => 3],
            [['name','currency_designation'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'name' => 'Name',
            'value' => 'Value',
            'currency_designation' => 'currency_designation'
        ];
    }
}
