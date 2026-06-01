<?php

use yii\db\Migration;

class m170403_133807_create_filter_links_table extends Migration
{
    public function up()
    {
        $this->createTable('filter_links', [
            'id'            => $this->primaryKey(),
            'city_id'       => $this->integer()->notNull(),
            'group_id'      => $this->integer()->notNull(),
            'link_text'     => $this->string()->notNull(),
            'query_params'  => $this->string()->notNull(),
            'alias'         => $this->string()->notNull(),
            'status'        => $this->integer(1)->notNull(),
            'click_counter' => $this->integer()->defaultValue(0),
            'created_at'    => $this->integer(),
            'updated_at'    => $this->integer(),
            'created_by'    => $this->integer(),
            'updated_by'    => $this->integer(),
        ]);
        
        // city_id
        $this->createIndex(
            'idx-filter_links-city_id',
            'filter_links',
            'city_id'
        );
        
        $this->addForeignKey(
            'fk-filter_links-city_id',
            'filter_links',
            'city_id',
            'city',
            'id',
            'CASCADE'
        );
        
        // group_id
        $this->createIndex(
            'idx-filter_links-group_id',
            'filter_links',
            'group_id'
        );
        
        $this->addForeignKey(
            'fk-filter_links-group_id',
            'filter_links',
            'group_id',
            'filter_group',
            'id',
            'CASCADE'
        );
    }

    // public function down()
    // {
    //     $this->dropTable('filter_links');
    // }
}
