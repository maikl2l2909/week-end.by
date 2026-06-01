<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice}}`.
 */
class m200724_085419_add_mass_rebill_disable_status_column_to_invoice_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('invoice', 'mass_rebill_disable_status', $this->boolean()->comment('не перевыставлять счёт при массовом перевыставлении'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('invoice', 'mass_rebill_disable_status');
    }
}
