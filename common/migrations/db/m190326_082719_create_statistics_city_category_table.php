<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%statistics_city_category}}`.
 */
class m190326_082719_create_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%statistics_city_category}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'city_id' => $this->integer()->notNull(),
            'category_id' => $this->integer(),
            'goal_visits' => $this->integer(),
            'paid_listings' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-statistics_city_category-city_id', '{{%statistics_city_category}}', 'city_id');
        $this->addForeignKey('fk-statistics_city_category-city_id', '{{%statistics_city_category}}', 'city_id', '{{%city}}', 'id');

        $this->createIndex('idx-statistics_city_category-category', '{{%statistics_city_category}}', 'category_id');
        $this->addForeignKey('fk-statistics_city_category-category_id', '{{%statistics_city_category}}', 'category_id', '{{%category}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%statistics_city_category}}');
    }
}
