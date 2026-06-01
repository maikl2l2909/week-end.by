<?php

use yii\db\Migration;

/**
 * Handles adding status to table `{{%category}}`.
 */
class m190410_142838_add_status_column_to_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('category', 'status', $this->boolean()->defaultValue(true));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('category', 'status');
    }
}
