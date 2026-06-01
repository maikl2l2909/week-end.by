<?php

use yii\db\Migration;

/**
 * Handles adding parking to table `place`.
 */
class m170622_090049_add_parking_column_to_place_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place}}', 'parking', $this->boolean()->defaultValue(0));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
