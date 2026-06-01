<?php

use yii\db\Migration;

class m170627_074151_create_complaints_table extends Migration
{
    public function up()
    {
        $this->createTable('complaints', [
            'id'          => $this->primaryKey()->unsigned(),
            'business_id' => $this->integer()->notNull(),
            'report_type' => $this->integer()->notNull(),
            'created_at'  => $this->integer()->notNull(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('complaints');
    }
}
