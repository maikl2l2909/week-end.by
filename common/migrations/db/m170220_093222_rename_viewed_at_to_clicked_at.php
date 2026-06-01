<?php

use yii\db\Migration;

class m170220_093222_rename_viewed_at_to_clicked_at extends Migration
{
    public function up()
    {
        $this->renameColumn('place', 'viewed_at', 'clicked_at');
        $this->renameColumn('property', 'viewed_at', 'clicked_at');
    }

    public function down()
    {
        echo "m170220_093222_place_clicked_at cannot be reverted.\n";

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
