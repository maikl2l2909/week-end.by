<?php

use yii\db\Migration;

class m170420_080147_city_add_h1_header_column extends Migration
{
    public function up()
    {
        $this->addColumn('city', 'h1_header', $this->string());
    }

    public function down()
    {
        echo "m170420_080147_city_add_h1_header_column cannot be reverted.\n";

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
