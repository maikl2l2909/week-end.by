<?php

use yii\db\Migration;

class m170406_132155_add_column_business_id_in_table_property extends Migration
{
    public function up()
    {
        $this->addColumn('property', 'business_id', $this->integer());

        $this->createIndex('fk_property_business', '{{%property}}', 'business_id', true);
        $this->addForeignKey('fk_property_business', '{{%property}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170406_132155_add_column_business_id_in_table_property cannot be reverted.\n";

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
