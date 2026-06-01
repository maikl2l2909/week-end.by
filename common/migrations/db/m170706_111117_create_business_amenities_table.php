<?php

use yii\db\Migration;

class m170706_111117_create_business_amenities_table extends Migration
{
    public function up()
    {
        $this->createTable('business_amenities', [
            'business_id' => $this->integer(),
            'amenity_id' => $this->integer(),
            'PRIMARY KEY(business_id, amenity_id)',
        ]);
        
        $this->createIndex(
            'idx-business_amenities-business_id',
            'business_amenities',
            'business_id'
        );
        
        $this->addForeignKey(
            'fk-business_amenities-business_id',
            'business_amenities',
            'business_id',
            'business',
            'id',
            'CASCADE',
            'CASCADE'
        );
        
        $this->createIndex(
            'idx-business_amenities-amenity_id',
            'business_amenities',
            'amenity_id'
        );
        
        $this->addForeignKey(
            'fk-business_amenities-amenity_id',
            'business_amenities',
            'amenity_id',
            'amenities',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }
    
    public function down()
    {
        $this->dropTable('business_amenities');
    }
}
