<?php

use yii\db\Migration;

class m170328_070344_place_add_phone2 extends Migration
{
    public function up()
    {
        $this->renameColumn('place', 'phone', 'phone1');
        $this->addColumn('place', 'phone2', $this->string(20));
    }

    public function down()
    {
        echo "m170328_070344_place_add_phone2 cannot be reverted.\n";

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
