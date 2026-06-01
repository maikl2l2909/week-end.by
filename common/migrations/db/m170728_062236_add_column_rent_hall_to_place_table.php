<?php

use yii\db\Migration;

class m170728_062236_add_column_rent_hall_to_place_table extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%place}}', 'rent_hall', $this->boolean()->defaultValue(false));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%place}}', 'rent_hall');
    }
}
