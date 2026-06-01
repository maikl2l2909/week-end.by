<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%exchange_rates_daily}}`.
 */
class m200203_123658_add_currency_designation_column_to_exchange_rates_daily_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%exchange_rates_daily}}', 'currency_designation',$this->string()->defaultValue(NULL));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%exchange_rates_daily}}', 'name');
    }
}
