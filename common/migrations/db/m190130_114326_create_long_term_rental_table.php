<?php

use yii\db\Migration;

/**
 * Handles the creation of table `long_term_rental`.
 */
class m190130_114326_create_long_term_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('long_term_rental', [
            'id' => $this->primaryKey(),
            'slug' => $this->string(255)->notNull()->unique(),
            'business_id' => $this->integer()->notNull(),
            'address' => $this->string(255)->notNull(),
            'rooms' => $this->tinyInteger()->notNull(),
            'price' => $this->integer(5)->notNull(),
            'phone_number' =>$this->string(18)->notNull(),
            'description' => $this->text(),
            'city_id' => $this->integer()->notNull(),
            'city_district_id' => $this->integer()->notNull(),
            'neighbourhood_id' => $this->integer(),
            'metro_station_id' => $this->integer(),
            'client_id' => $this->integer()->notNull(),
            'created_by' => $this->integer()->notNull(),
            'updated_by' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        $this->createIndex(
            'long_term_rental_id_uindex',
            'long_term_rental',
            'id'
        );

        $this->createIndex(
            'long_term_rental_slug_uindex',
            'long_term_rental',
            'slug'
        );

        $this->createIndex(
            'long_term_rental_business_id_fk',
            'long_term_rental',
            'business_id'
        );

        $this->createIndex(
            'long_term_rental_city_id_fk',
            'long_term_rental',
            'city_id'
        );

        $this->createIndex(
            'long_term_rental_metro_station_id_fk',
            'long_term_rental',
            'metro_station_id'
        );

        $this->addForeignKey(
            'long_term_rental_business_id_fk',
            'long_term_rental',
            'business_id',
            'business',
            'id'
        );

        $this->addForeignKey(
            'long_term_rental_city_id_fk',
            'long_term_rental',
            'city_id',
            'city',
            'id'
        );

        $this->addForeignKey(
            'long_term_rental_metro_station_id_fk',
            'long_term_rental',
            'metro_station_id',
            'metro_station',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('long_term_rental');
    }
}
