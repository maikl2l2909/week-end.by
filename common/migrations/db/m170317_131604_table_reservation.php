<?php

use yii\db\Migration;

class m170317_131604_table_reservation extends Migration
{
    public function up()
    {
        $this->createTable('{{%table_reservation}}', [
            'id' => $this->primaryKey(),
            'place_id' => $this->integer()->notNull(),
            'user_name' => $this->string(50)->notNull(),
            'user_phone' => $this->string()->notNull(),
            'reservation_date' => $this->integer()->notNull(),
            'guests' => $this->integer()->notNull(),
            'comment' => $this->text(),
            'ip' => 'VARBINARY(255)',
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'token' => $this->string(40)->notNull(),
        ]);

        $this->createIndex('fk_table_reservation_place', '{{%table_reservation}}', 'place_id');
        $this->addForeignKey('fk_table_reservation_place', '{{%table_reservation}}', 'place_id', '{{%place}}', 'id', 'cascade', 'cascade');
    }

    // public function down()
    // {
    //     $this->dropForeignKey('fk_table_reservation_place', '{{%table_reservation}}');
    //
    //     $this->dropTable('{{%table_reservation}}');
    // }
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
