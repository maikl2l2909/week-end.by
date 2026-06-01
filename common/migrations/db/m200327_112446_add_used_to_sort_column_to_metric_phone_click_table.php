<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%metric_phone_click}}`.
 */
class m200327_112446_add_used_to_sort_column_to_metric_phone_click_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('metric_phone_click', 'used_to_sort', $this->boolean()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('metric_phone_click', 'used_to_sort');
    }
}
