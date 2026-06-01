<?php

use yii\db\Migration;

class m171005_084424_remove_old_tables extends Migration
{
    public function safeUp()
    {
        $this->dropTable('{{%metric_property_phone_click}}');
        $this->dropTable('{{%metric_property_view}}');
        $this->dropTable('{{%metric_place_view}}');
        $this->dropTable('{{%metric_stomatology_view}}');
        $this->dropForeignKey('fk_property_client','{{%property}}');
        $this->dropIndex('fk_property_client', '{{%property}}');
        $this->dropColumn('{{%property}}', 'client_id');
        $this->dropColumn('{{%property}}', 'status');
        $this->dropForeignKey('fk_place_client','{{%place}}');
        $this->dropIndex('fk_place_client', '{{%place}}');
        $this->dropColumn('{{%place}}', 'client_id');
        $this->dropColumn('{{%place}}', 'status');
        $this->dropIndex('fk_stomatology_client', '{{%stomatology}}');
        $this->dropColumn('{{%stomatology}}', 'client_id');
        $this->dropColumn('{{%stomatology}}', 'status');
    }

    public function safeDown()
    {
        echo "m171005_084424_remove_old_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m171005_084424_remove_old_tables cannot be reverted.\n";

        return false;
    }
    */
}
