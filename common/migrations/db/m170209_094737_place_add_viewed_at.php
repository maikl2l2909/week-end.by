<?php

use yii\db\Migration;

class m170209_094737_place_add_viewed_at extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'viewed_at', $this->integer(10));
    }

    public function down()
    {
        echo "m170209_094737_place_add_viewed_at cannot be reverted.\n";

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
