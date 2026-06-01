<?php

use yii\db\Migration;

class m170531_091833_add_column_clicked_at_to_stomatology extends Migration
{
    public function up()
    {
        $this->addColumn('stomatology', 'clicked_at', $this->integer());
    }

    public function down()
    {
        echo "m170531_091833_add_column_clicked_at_to_stomatology cannot be reverted.\n";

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
