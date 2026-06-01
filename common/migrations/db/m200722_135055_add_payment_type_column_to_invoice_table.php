<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice}}`.
 */
class m200722_135055_add_payment_type_column_to_invoice_table extends Migration
{
    public function safeUp()
    {
        $this->addColumn('invoice', 'payment_type', $this->boolean()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('invoice', 'payment_type');
    }
}
