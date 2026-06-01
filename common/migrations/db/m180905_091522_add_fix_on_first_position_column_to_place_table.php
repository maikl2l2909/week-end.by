<?php

class m180905_091522_add_fix_on_first_position_column_to_place_table extends \yii\db\Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->addColumn('place', 'fix_on_first_position', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropColumn('place', 'fix_on_first_position');
    }
}
