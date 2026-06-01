<?php

use yii\db\Migration;

class m170327_093028_add_price_column_to_menu_item extends Migration
{
    public function up()
    {
        $this->addColumn(
            'menu_item', 'price',
            $this->integer()->notNull()
        );
    }

    // public function down()
    // {
    //     $this->dropColumn('menu_item', 'price');
    // }
}
