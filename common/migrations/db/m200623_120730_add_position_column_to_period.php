<?php

use yii\db\Migration;

/**
 * Class m200623_120730_add_position_column_to_period
 */
class m200623_120730_add_position_column_to_period extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('period', 'position', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('period', 'position');
    }
}
