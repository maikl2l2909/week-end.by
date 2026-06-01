<?php

use yii\db\Migration;

class m170324_090314_create_table_stomatology extends Migration
{
    public function up()
    {
        $this->createTable('{{%stomatology}}', [
            'id' => $this->primaryKey(),
            'slug' => $this->string()->notNull(),
            'name' => $this->string()->notNull(),
            'description' => $this->text()->notNull(),
            'address' => $this->string()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'city_id' => $this->integer()->notNull(),
            'city_district_id' => $this->integer()->notNull()->unsigned(),
            'neighbourhood_id' => $this->integer()->notNull()->unsigned(),
            'metro_station_id' => $this->integer(),
            'email' => $this->string(),
            'UNP' => $this->string(9)->notNull(),
            'site' => $this->string(50),
            'parking' => $this->boolean(),
            'lat' => 'FLOAT(10, 6)',
            'lng' => 'FLOAT(10, 6)',
            'installment' => $this->boolean()->comment('лечат ли в рассрочку?'),
            'children' => $this->boolean()->comment('лечат ли детей?'),
            'halva' => $this->boolean()->comment('принимают ли халву?'),
            'card_payments' => $this->boolean()->comment('оплата пластиковой картой?'),
            'status' => $this->smallInteger(),
            'position' => $this->smallInteger(),
            'other' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        $this->createIndex('fk_stomatology_client', '{{%stomatology}}', 'client_id');
        $this->createIndex('fk_stomatology_city', '{{%stomatology}}', 'city_id');
        $this->createIndex('fk_stomatology_city_district', '{{%stomatology}}', 'city_district_id');
        $this->createIndex('fk_stomatology_city_neighbourhood', '{{%stomatology}}', 'neighbourhood_id');
        $this->createIndex('fk_stomatology_metro_station', '{{%stomatology}}', 'metro_station_id');
        $this->addForeignKey('fk_stomatology_client', '{{%stomatology}}', 'client_id', '{{%client}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk_stomatology_city', '{{%stomatology}}', 'city_id', '{{%city}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk_stomatology_city_district', '{{%stomatology}}', 'city_district_id', '{{%city_district}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk_stomatology_neighbourhood', '{{%stomatology}}', 'neighbourhood_id', '{{%neighbourhood}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk_stomatology_metro_station', '{{%stomatology}}', 'metro_station_id', '{{%metro_station}}', 'id', 'cascade', 'cascade');
    }

    public function down()
    {
        echo "m170324_065410_create_table_stomatology cannot be reverted.\n";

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


