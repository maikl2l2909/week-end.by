<?php

use yii\db\Migration;

/**
 * Handles adding confirm_date to table `table_reservation`.
 */
class m170928_064348_add_confirm_date_column_to_table_reservation_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%table_reservation}}', 'confirm_date', $this->integer()->defaultValue(null));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%table_reservation}}', 'confirm_date');
    }
}
