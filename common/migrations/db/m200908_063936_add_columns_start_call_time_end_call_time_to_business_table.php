<?php

use yii\db\Migration;

/**
 * Class m200908_063936_add_columns_start_call_time_end_call_time_to_business_table
 */
class m200908_063936_add_columns_start_call_time_end_call_time_to_business_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('business', 'start_call_time', $this->time()->defaultValue(null));
        $this->addColumn('business', 'end_call_time', $this->time()->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('business', 'start_call_time');
        $this->dropColumn('business', 'end_call_time');
    }
}
