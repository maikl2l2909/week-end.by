<?php

use yii\db\Migration;

/**
 * Handles adding guest_count to table `place`.
 */
class m170712_092919_add_guest_count_column_to_place_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place}}', 'guest_count', $this->integer(4));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
