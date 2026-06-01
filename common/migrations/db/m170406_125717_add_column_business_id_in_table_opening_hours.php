<?php

use yii\db\Migration;

class m170406_125717_add_column_business_id_in_table_opening_hours extends Migration
{
    public function up()
    {
        $this->addColumn('opening_hours', 'business_id', $this->integer());

        $this->createIndex('fk_opening_hours_business', '{{%opening_hours}}', 'business_id', true);
        $this->addForeignKey('fk_opening_hours_business', '{{%opening_hours}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170406_125717_rename_column_place_id_to_business_id cannot be reverted.\n";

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
