<?php

use yii\db\Migration;

class m170706_105606_create_amenities_table extends Migration
{
    public function up()
    {
        $this->createTable('amenities', [
            'id'          => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'name'        => $this->string()->notNull(),
            'active'      => $this->boolean()->defaultValue(0),
            
            // default
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('amenities');
    }
}
