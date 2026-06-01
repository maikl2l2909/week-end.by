<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice}}`.
 */
class m190711_083610_create_invoice_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%invoice}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'total' => $this->decimal('9', '2')->notNull()->defaultValue(0),
            'billed_at' => $this->date(),
            'due_date' => $this->date()->notNull(),
            'paid_at' => $this->date(),
            'description' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            ],
            'AUTO_INCREMENT=10000'
        );

        $this->createIndex(
            'idx-invoice-client_id',
            'invoice',
            'client_id'
        );

        $this->addForeignKey(
            'fk-invoice-client_id',
            'invoice',
            'client_id',
            'client',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%invoice}}');
    }
}
