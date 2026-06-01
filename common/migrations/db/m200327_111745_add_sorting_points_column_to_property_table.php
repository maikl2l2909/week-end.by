<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%property}}`.
 */
class m200327_111745_add_sorting_points_column_to_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('property', 'sorting_points', $this->integer()->defaultValue(0)->comment('баллы для сортировки'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('property', 'sorting_points');
    }
}
