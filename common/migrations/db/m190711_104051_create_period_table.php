<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%period}}`.
 */
class m190711_104051_create_period_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%period}}', [
            'id' => $this->primaryKey(),
            'business_id' => $this->integer()->notNull(),
            'invoice_id' => $this->integer(),
            'start_date' => $this->date(),
            'end_date' => $this->date(),
            'total' => $this->decimal('9', '2')->notNull()->defaultValue(0),
            'description' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex(
            'idx-period-business_id',
            'period',
            'business_id'
        );

        $this->addForeignKey(
            'fk-period-business_id',
            'period',
            'business_id',
            'business',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-period-invoice_id',
            'period',
            'invoice_id'
        );

        $this->addForeignKey(
            'fk-period-invoice_id',
            'period',
            'invoice_id',
            'invoice',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-period-invoice_id',
            'period'
        );

        $this->dropIndex(
            'idx-period-invoice_id',
            'period'
        );

        $this->dropForeignKey(
            'fk-period-business_id',
            'period'
        );

        $this->dropIndex(
            'idx-period-business_id',
            'period'
        );

        $this->dropTable('{{%period}}');
    }
}
