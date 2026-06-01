<?php

use yii\db\Migration;

class m170530_092751_add_column_email_recipient_to_place_table extends Migration
{
    public function up()
    {
        $this->addColumn('place', 'email_recipient', $this->string(50)->defaultValue(null));
    }
}
