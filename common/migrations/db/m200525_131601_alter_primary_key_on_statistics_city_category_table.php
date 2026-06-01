<?php

use yii\db\Migration;

/**
 * Class m200525_131601_alter_primary_key_on_statistics_city_category_table
 */
class m200525_131601_alter_primary_key_on_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('idx-statistics_city_category-id', 'statistics_city_category', 'id');
        $this->dropPrimaryKey('PRIMARY', 'statistics_city_category');
        $this->dropForeignKey('fk-statistics_city_category-category_id', 'statistics_city_category');
        $this->dropForeignKey('fk-statistics_city_category-city_id', 'statistics_city_category');

        $this->addPrimaryKey('pk-statistics_city_category-date-city_id-category_id',
            'statistics_city_category',[
                'date',
                'city_id',
                'category_id'
            ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
