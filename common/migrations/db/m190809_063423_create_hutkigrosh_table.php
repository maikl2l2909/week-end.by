<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hutkigrosh}}`.
 */
class m190809_063423_create_hutkigrosh_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%hutkigrosh}}', [
            'id' => $this->primaryKey(),
            'invoice_id' => $this->integer(),
            'erip_id' => $this->integer(),
            'bill_id' => $this->string(),
            'due_date' => $this->dateTime(),
            'added_date' => $this->dateTime(),
            'payed_date' => $this->dateTime(),
            'full_name' => $this->string(),
            'phone' => $this->string(),
            'phone_notify' => $this->boolean()->defaultValue(STATUS_ACTIVE),
            'email' => $this->string(),
            'email_notify' => $this->boolean()->defaultValue(STATUS_ACTIVE),
            'address' => $this->string(),
            'amount' => $this->decimal(8,2),
            'currency' => $this->string(3)->defaultValue('BYN'),
            'status' => $this->integer(),
        ], $tableOptions);

        $this->createIndex(
            'idx-hutkigrosh-invoice_id',
            'hutkigrosh',
            'invoice_id'
        );

        $this->addForeignKey(
            'fk-hutkigrosh-invoice_id',
            'hutkigrosh',
            'invoice_id',
            'invoice',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hutkigrosh}}');
    }
}
