<?php

use yii\db\Migration;

class m170420_075636_add_columns_recommended_price_into_tbl_city extends Migration
{
    public function up()
    {
        $this->addColumn('city', 'recommended_price1', $this->integer(11)->defaultValue(null)->unsigned()->comment('Рекомендованная цена аренды 1-комн. кв.'));
        $this->addColumn('city', 'recommended_price2', $this->integer(11)->defaultValue(null)->unsigned()->comment('Рекомендованная цена аренды 2-комн. кв.'));
        $this->addColumn('city', 'recommended_price3', $this->integer(11)->defaultValue(null)->unsigned()->comment('Рекомендованная цена аренды 3-комн. кв.'));
        $this->addColumn('city', 'recommended_price4', $this->integer(11)->defaultValue(null)->unsigned()->comment('Рекомендованная цена аренды 4+ комн. кв.'));
    }

    public function down()
    {
        echo "m170420_075636_add_columns_recommended_price_into_tbl_city cannot be reverted.\n";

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
