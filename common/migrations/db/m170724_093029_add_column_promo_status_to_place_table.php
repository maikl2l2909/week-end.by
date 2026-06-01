<?php

use yii\db\Migration;

class m170724_093029_add_column_promo_status_to_place_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%place}}', 'promo_status', $this->boolean()->defaultValue(false));
    }
}
