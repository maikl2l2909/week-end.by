<?php

use yii\db\Migration;

/**
 * Class m200625_132826_add_order_to_city_table
 */
class m200625_132826_add_order_to_city_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('city', 'order', $this->integer(4)->comment('Столбец для сортировки городов'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('city', 'order');
    }

}
