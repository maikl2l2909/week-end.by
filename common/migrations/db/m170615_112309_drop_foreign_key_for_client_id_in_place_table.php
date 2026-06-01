<?php

use yii\db\Migration;

class m170615_112309_drop_foreign_key_for_client_id_in_place_table extends Migration
{
    public function up()
    {
        $this->dropForeignKey('place_city_id_fk', '{{%place}}');
    }
}
