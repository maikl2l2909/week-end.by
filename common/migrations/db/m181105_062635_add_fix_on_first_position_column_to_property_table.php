<?php

use yii\db\Migration;

/**
 * Handles adding fix_on_first_position to table `property`.
 */
class m181105_062635_add_fix_on_first_position_column_to_property_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->addColumn('property', 'fix_on_first_position', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropColumn('property', 'fix_on_first_position');
    }
}
