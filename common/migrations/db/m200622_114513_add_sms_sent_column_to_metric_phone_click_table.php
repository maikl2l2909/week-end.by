<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%metric_phone_click}}`.
 */
class m200622_114513_add_sms_sent_column_to_metric_phone_click_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metric_phone_click', 'sms_sent', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('metric_phone_click', 'sms_sent');
    }
}
