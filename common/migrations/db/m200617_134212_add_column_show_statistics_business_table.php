<?php

use yii\db\Migration;

/**
 * Class m200617_134212_add_column_show_statistics_business_table
 */
class m200617_134212_add_column_show_statistics_business_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('business', 'show_statistics', $this->boolean()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('business', 'show_statistics');
    }
}
