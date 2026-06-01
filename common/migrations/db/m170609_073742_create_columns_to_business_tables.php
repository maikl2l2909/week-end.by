<?php

use yii\db\Migration;

class m170609_073742_create_columns_to_business_tables extends Migration
{
    public function up()
    {
        $this->addColumn( '{{%business}}', 'client_id', $this->integer()->defaultValue(null) );
        $this->addColumn( '{{%business}}', 'city_id',   $this->integer()->defaultValue(null) );
        $this->addColumn( '{{%business}}', 'status',    $this->smallInteger()->defaultValue(0) );
        
        $this->createIndex('fk_business_client',   '{{%business}}', 'client_id');
        $this->addForeignKey('fk_business_client', '{{%business}}', 'client_id', '{{%client}}', 'id', 'cascade', 'cascade');

        $this->createIndex('fk_business_city',   '{{%business}}', 'city_id');
        $this->addForeignKey('fk_business_city', '{{%business}}', 'city_id', '{{%city}}', 'id', 'cascade', 'cascade');
    }

    // public function down()
    // {
    //     return true;
    // }
}
