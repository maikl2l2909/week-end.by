<?php

use yii\db\Migration;

/**
 * Handles adding status to table `{{%invoice}}`.
 */
class m190729_165606_add_status_column_to_invoice_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('invoice', 'status', $this->boolean()->notNull()->defaultValue(true));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('invoice', 'status');
    }
}
