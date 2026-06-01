<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%statistics_city_category}}`.
 */
class m190904_134257_add_total_listings_column_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('statistics_city_category', 'total_listings', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('statistics_city_category', 'total_listings');
    }
}
