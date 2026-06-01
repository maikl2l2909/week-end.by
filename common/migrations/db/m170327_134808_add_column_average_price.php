<?php

use yii\db\Migration;

class m170327_134808_add_column_average_price extends Migration
{
    public function up()
    {
        $this->addColumn('city', 'average_price', $this->integer(11)->defaultValue(null)->unsigned()->comment('Средняя цена'));
    }

    public function down()
    {
        echo "m170327_134808_add_column_average_price cannot be reverted.\n";

        return false;
    }

    /*
    // Use safeUp/safeDown to run migration code within a transaction
    public function safeUp()
    {
    }

    public function safeDown()
    {
    }
    */
}
