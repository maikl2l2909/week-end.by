<?php

use yii\db\Migration;

/**
 * Class m200805_083446_add_column_favorite_counter_to_table_business
 */
class m200805_083446_add_column_favorite_counter_to_table_business extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('business', 'favorite_counter', $this->smallInteger()->defaultValue(0)->comment('кол-во добавлений квартиры в избранное'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('business', 'favorite_counter');
    }
}
