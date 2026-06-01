<?php

use yii\db\Migration;

class m170420_121136_add_column_active_properties_count_into_tbl_city extends Migration
{
    public function up()
    {
        $this->addColumn('city', 'active_properties_count', $this->smallInteger(6)->unsigned()->after('active_places_count')->comment('Количество активных квартир')->defaultValue(0));
    }

    public function down()
    {
        echo "m170420_121136_add_column_active_properties_count_into_tbl_city cannot be reverted.\n";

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
