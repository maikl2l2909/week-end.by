<?php

use yii\db\Migration;

class m170406_132111_add_column_business_id_in_table_place extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'business_id', $this->integer());

        $this->createIndex('fk_place_business', '{{%place}}', 'business_id', true);
        $this->addForeignKey('fk_place_business', '{{%place}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170406_132111_add_column_business_id_in_table_place cannot be reverted.\n";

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
