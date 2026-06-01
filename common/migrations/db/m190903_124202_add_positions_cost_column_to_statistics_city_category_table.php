<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%statistics_city_category}}`.
 */
class m190903_124202_add_positions_cost_column_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('statistics_city_category', 'positions_cost', $this->decimal(8,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('statistics_city_category', 'positions_cost');
    }
}
