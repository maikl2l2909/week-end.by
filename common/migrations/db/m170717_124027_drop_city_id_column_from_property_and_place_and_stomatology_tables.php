<?php

use yii\db\Migration;

class m170717_124027_drop_city_id_column_from_property_and_place_and_stomatology_tables extends Migration
{
    public function safeUp()
    {
        $this->dropIndex('place_city_id_fk', '{{%place}}');
        $this->dropIndex('place_id_uindex', '{{%place}}');
        $this->dropColumn('{{%place}}', 'city_id');

        $this->dropForeignKey('fk_property_city', '{{%property}}');
        $this->dropIndex('fk_property_city', '{{%property}}');
        $this->dropColumn('{{%property}}', 'city_id');

        $this->dropIndex('fk_stomatology_city', '{{%stomatology}}');
        $this->dropColumn('{{%stomatology}}', 'city_id');
    }

    public function safeDown()
    {
        echo "m170717_124027_drop_city_id_column_from_property_and_place_and_stomatology_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m170717_124027_drop_city_id_column_from_property_and_place_and_stomatology_tables cannot be reverted.\n";

        return false;
    }
    */
}
