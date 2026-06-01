<?php

use yii\db\Migration;

class m170801_113222_add_rent_hall_column_to_homestead_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%homestead}}', 'rent_hall', $this->boolean()->defaultValue(0));
    }

    public function down()
    {
        $this->dropColumn('{{%homestead}}', 'rent_hall');
    }
}
