<?php

use yii\db\Migration;

class m170406_131600_add_column_business_id_in_table_stomatology extends Migration
{
    public function up()
    {
        $this->addColumn('stomatology', 'business_id', $this->integer());

        $this->createIndex('fk_stomatology_business', '{{%stomatology}}', 'business_id', true);
        $this->addForeignKey('fk_stomatology_business', '{{%stomatology}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170406_131600_rename_column_stomatology_id_to_business_id_in_table_opening_hours cannot be reverted.\n";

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
