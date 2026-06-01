<?php

namespace common\models;

use Mpdf\Tag\I;
use Yii;

/**
 * This is the model class for table "hutkigrosh".
 *
 * @property int $id
 * @property int $invoice_id
 * @property int $erip_id
 * @property string $bill_id
 * @property string $due_date
 * @property string $added_date
 * @property string $payed_date
 * @property string $full_name
 * @property string $phone
 * @property int $phone_notify
 * @property string $email
 * @property int $email_notify
 * @property string $address
 * @property string $amount
 * @property string $currency
 * @property int $status
 *
 * @property Invoice $invoice
 */
class Hutkigrosh extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hutkigrosh';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['invoice_id', 'erip_id', 'status'], 'integer'],
            [['phone_notify', 'email_notify'], 'boolean'],
            [['due_date', 'added_date', 'payed_date'], 'safe'],
            [['amount'], 'number'],
            [['bill_id', 'full_name', 'phone', 'email', 'address'], 'string', 'max' => 255],
            [['currency'], 'string', 'max' => 3],
            [['invoice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Invoice::className(), 'targetAttribute' => ['invoice_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'invoice_id' => 'Invoice ID',
            'erip_id' => 'Erip ID',
            'bill_id' => 'Bill ID',
            'due_date' => 'Due Date',
            'added_date' => 'Added Date',
            'payed_date' => 'Payed Date',
            'full_name' => 'Full Name',
            'phone' => 'Phone',
            'phone_notify' => 'Phone Notify',
            'email' => 'Email',
            'email_notify' => 'Email Notify',
            'address' => 'Address',
            'amount' => 'Amount',
            'currency' => 'Currency',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvoice()
    {
        return $this->hasOne(Invoice::class, ['id' => 'invoice_id']);
    }
}
