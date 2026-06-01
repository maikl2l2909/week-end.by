<?php

use yii\db\Migration;

/**
 * Class m200604_093137_default_value_for_business_phones_table
 */
class m200604_093137_default_value_for_business_phones_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('business_phone', 'type', $this->integer(11)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('business_phone', 'type', $this->integer(11));
    }

}
