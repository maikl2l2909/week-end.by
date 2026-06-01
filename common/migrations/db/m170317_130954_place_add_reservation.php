<?php

use yii\db\Migration;

class m170317_130954_place_add_reservation extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'reservation', $this->boolean());
    }

    public function down()
    {
        echo "m170317_130954_place_add_reservation cannot be reverted.\n";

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
