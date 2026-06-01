<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel}}`.
 */
class m190720_150746_create_hotel_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel}}', [
            'id' => $this->primaryKey(),
            'business_id' => $this->integer(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'address' => $this->string()->notNull(),
            'description' => $this->text(),
            'city_district_id' => $this->integer(),
            'neighbourhood_id' => $this->integer(),
            'metro_station_id' => $this->integer(),
            'lat' => $this->float(10.6),
            'lng' => $this->float(10.6),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'position' => $this->smallInteger(4),
            'show_on_city_page' => $this->boolean(),
        ]);

        $this->createIndex(
            'idx-hotel-business_id',
            'hotel',
            'business_id'
        );

        $this->addForeignKey(
            'fk-hotel-business_id',
            'hotel',
            'business_id',
            'business',
            'id',
            'CASCADE'
        );

        $this->insert('category', [
            'name' => 'Отели',
            'name_eng' => 'hotel',
            'status' => 1,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('category', ['name_eng' => 'hotel']);

        $this->dropForeignKey(
            'fk-hotel-business_id',
            'hotel'
        );

        // drops index for column `author_id`
        $this->dropIndex(
            'idx-hotel-business_id',
            'hotel'
        );

        $this->dropTable('{{%hotel}}');
    }
}
