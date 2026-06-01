<?php

use yii\db\Migration;

/**
 * Handles adding reservation_type to table `table_reservation`.
 */
class m170908_112703_add_reservation_type_column_to_table_reservation_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%table_reservation}}', 'type_reservation', $this->boolean()->defaultValue(0));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%table_reservation}}', 'type_reservation');
    }
}
