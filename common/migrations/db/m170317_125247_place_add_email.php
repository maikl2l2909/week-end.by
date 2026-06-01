<?php

use yii\db\Migration;

class m170317_125247_place_add_email extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'email', $this->string(50));
    }

    public function down()
    {
        echo "m170317_125247_place_add_email cannot be reverted.\n";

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
