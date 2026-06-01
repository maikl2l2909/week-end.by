<?php

use yii\db\Migration;

class m170328_071856_stomatology_add_phone extends Migration
{
    public function up()
    {
        $this->addColumn('stomatology', 'phone1', $this->string(20));
        $this->addColumn('stomatology', 'phone2', $this->string(20));
    }

    public function down()
    {
        echo "m170328_071856_stomatology_add_phone cannot be reverted.\n";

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
