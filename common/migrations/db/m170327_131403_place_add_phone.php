<?php

use yii\db\Migration;

class m170327_131403_place_add_phone extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'phone', $this->string(20));
    }

    public function down()
    {
        echo "m170327_131403_place_add_phone cannot be reverted.\n";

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
