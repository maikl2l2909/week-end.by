<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%statistics_city_category}}`.
 */
class m190903_093126_add_visits_column_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('statistics_city_category','visits', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('statistics_city_category', 'visits');
    }
}
