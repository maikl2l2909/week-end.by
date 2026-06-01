<?php

class m180808_110617_create_position_statistic_table extends \yii\db\Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('{{%position_statistic}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'city_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'subcategory_id' => $this->integer()->defaultValue(null),
            'position_type' => $this->integer()->notNull(),
            'clicks' => $this->integer()->unsigned()->defaultValue(0),
        ], $tableOptions);
        
        $this->createIndex('idx-position_statistic-city_id', '{{%position_statistic}}', 'city_id');
        $this->addForeignKey('fk-position_statistic-city_id', '{{%position_statistic}}', 'city_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
        
        $this->createIndex('idx-position_statistic-category_id', '{{%position_statistic}}', 'category_id');
        $this->addForeignKey('fk-position_statistic-category_id', '{{%position_statistic}}', 'category_id', '{{%category}}', 'id', 'CASCADE', 'CASCADE');
    }
    
    public function down()
    {
        $this->dropTable('{{%position_statistic}}');
    }
}
