<?php

use yii\db\Migration;

class m170407_114324_add_columns_with_average_prices_into_table_city extends Migration
{
    public function up()
    {
        $this->renameColumn('city', 'average_price', 'average_price1');
        $this->dropCommentFromColumn('city', 'average_price1');
        $this->addCommentOnColumn('city','average_price1', 'Средняя цена аренды 1-комн. кв.');
        $this->addColumn('city', 'average_price2', $this->integer(11)->defaultValue(null)->unsigned()->comment('Средняя цена аренды 2-комн. кв.'));
        $this->addColumn('city', 'average_price3', $this->integer(11)->defaultValue(null)->unsigned()->comment('Средняя цена аренды 3-комн. кв.'));
        $this->addColumn('city', 'average_price4', $this->integer(11)->defaultValue(null)->unsigned()->comment('Средняя цена аренды 4+ комн. кв.'));
    }

    public function down()
    {
        echo "m170407_114324_add_columns_with_average_prices_into_table_city cannot be reverted.\n";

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
