<?php

use yii\db\Migration;

/**
 * Class m191125_074929_add_yandex_direct_cost_and_google_adwords_cost_to_statistics_city_category_table
 */
class m191125_074929_add_yandex_direct_cost_and_google_adwords_cost_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%statistics_city_category}}', 'google_adwords_cost',$this->decimal(8, 2)->defaultValue(0.00));
        $this->addColumn('{{%statistics_city_category}}', 'yandex_direct_cost', $this->decimal(8, 2)->defaultValue(0.00));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%statistics_city_category}}', 'google_adwords_cost');
        $this->dropColumn('{{%statistics_city_category}}', 'yandex_direct_cost');
    }
}
