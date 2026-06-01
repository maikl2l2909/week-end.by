<?php

use yii\db\Migration;

class m170313_150053_add_col_title_tbl_property extends Migration
{
    public function up()
    {
        $this->addColumn('property','title',$this->string(255)->defaultValue(null)->comment('Заголовок h1'));
    }

    public function down()
    {
        echo "m170313_150053_add_col_title_tbl_property cannot be reverted.\n";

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
