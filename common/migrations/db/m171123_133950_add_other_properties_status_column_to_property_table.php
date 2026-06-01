<?php

use yii\db\Migration;

/**
 * Handles adding other_properties_status to table `property`.
 */
class m171123_133950_add_other_properties_status_column_to_property_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%property}}', 'other_properties_status', $this->boolean()->defaultValue(1));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%property}}', 'other_properties_status');
    }
}
