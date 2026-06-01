<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%business}}`.
 */
class m200622_084822_add_send_sms_column_to_business_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('business', 'send_sms', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('business', 'send_sms');
    }
}
