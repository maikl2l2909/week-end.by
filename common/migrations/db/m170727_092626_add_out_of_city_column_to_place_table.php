<?php

use yii\db\Migration;

/**
 * Handles adding out_of_city to table `place`.
 */
class m170727_092626_add_out_of_city_column_to_place_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%place}}', 'out_of_city', $this->boolean()->defaultValue(false));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
