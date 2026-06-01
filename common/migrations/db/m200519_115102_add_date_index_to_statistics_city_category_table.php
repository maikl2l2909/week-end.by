<?php

use yii\db\Migration;

/**
 * Class m200519_115102_add_date_index_to_statistics_city_category_table
 */
class m200519_115102_add_date_index_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'idx-date',
            'statistics_city_category',
            'date'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-date', 'statistics_city_category');
    }
}
