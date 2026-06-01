<?php

use yii\db\Migration;

class m170801_095004_insert_data_from_category_table extends Migration
{
    public function safeUp()
    {
        $this->insert('{{%category}}', [
            'id' => \common\models\Business::CATEGORY_HOMESTEAD,
            'name' => 'Усадьбы',
            'name_eng' => 'homestead',
        ]);
    }

    public function safeDown()
    {
        echo "m170801_095004_insert_data_from_category_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m170801_095004_insert_data_from_category_table cannot be reverted.\n";

        return false;
    }
    */
}
