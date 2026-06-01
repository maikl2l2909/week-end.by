<?php

use yii\db\Migration;

/**
 * Class m200526_062207_add_columns_created_at_updated_at_created_by_updated_by_to_business_table
 */
class m200526_062207_add_columns_created_at_updated_at_created_by_updated_by_to_business_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('business', 'created_at', $this->integer());
        $this->addColumn('business', 'updated_at', $this->integer());
        $this->addColumn('business', 'created_by', $this->integer());
        $this->addColumn('business', 'updated_by', $this->integer());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('business', 'created_at');
        $this->dropColumn('business', 'updated_at');
        $this->dropColumn('business', 'created_by');
        $this->dropColumn('business', 'updated_by');
    }
}
