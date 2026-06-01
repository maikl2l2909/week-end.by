<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%statistics_city_category}}`.
 */
class m191127_085123_add_exchange_rate_USD_column_to_statistics_city_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%statistics_city_category}}', 'exchange_rate_USD',$this->decimal(8, 4)->defaultValue(0.0000)->comment('Отношение USD к BYN'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%statistics_city_category}}', 'exchange_rate_USD');
    }
}
