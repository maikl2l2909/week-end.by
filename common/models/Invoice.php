<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "invoice".
 *
 * @property int $id
 * @property int $client_id
 * @property string $total
 * @property string $billed_at
 * @property string $due_date
 * @property string $paid_at
 * @property string $description
 * @property int $created_at
 * @property int $updated_at
 * @property boolean $payment_type
 * @property boolean $mass_rebill_disable_status
 *
 * @property Client $client
 * @property Period[] $periods
 */
class Invoice extends ActiveRecord
{
    const NAL = 0;
    const BEZNAL = 1;

    public
        $groupBy,
        $startDate,
        $endDate
    ;

    public $amount;
    public $day;
    public $amountDay;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'invoice';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['client_id', 'due_date'], 'required'],
            [['client_id', 'created_at', 'updated_at', 'status'], 'integer'],
            [['total'], 'number'],
            [['billed_at', 'due_date', 'paid_at'], 'safe'],
            [['description'], 'string'],
            [['payment_type', 'mass_rebill_disable_status'], 'boolean'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            ['due_date', function () {
                if((new \DateTime($this->due_date))->modify('+1 day')->getTimestamp() < strtotime("now")){
                    $this->addError('due_date','Последний день оплаты не может быть раньше сегодняшнего.');
                }
            }, 'on' => 'create'], // последний день оплаты не может быть раньше сегодняшнего
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => '№ счёта',
            'client_id' => '№ клиента',
            'total' => 'Сумма',
            'billed_at' => 'Выставлен',
            'due_date' => 'Последний день оплаты',
            'paid_at' => 'Оплачен',
            'description' => 'Описание',
            'created_at' => 'Создан',
            'updated_at' => 'Изменён',
            'status' => 'Статус',
            'payment_type' => 'Способ оплаты',
            'mass_rebill_disable_status' => 'Не учитывать при массовом перевыставлении',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPeriods()
    {
        return $this->hasMany(Period::className(), ['invoice_id' => 'id']);
    }

    public function archive()
    {
        $this->setAttribute('status',0);
        return $this->save();
    }

    public function unarchive()
    {
        $this->setAttribute('status',1);
        return $this->save();
    }
}
