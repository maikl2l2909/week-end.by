<?php

use yii\db\Migration;

class m170601_083251_add_columns_to_opening_hours_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%opening_hours}}', 'mon_off', $this->boolean()->defaultValue(0)->comment('Выходной в Пн'));
        $this->addColumn('{{%opening_hours}}', 'tue_off', $this->boolean()->defaultValue(0)->comment('Выходной в Вт'));
        $this->addColumn('{{%opening_hours}}', 'wed_off', $this->boolean()->defaultValue(0)->comment('Выходной в Ср'));
        $this->addColumn('{{%opening_hours}}', 'thu_off', $this->boolean()->defaultValue(0)->comment('Выходной в Чт'));
        $this->addColumn('{{%opening_hours}}', 'fri_off', $this->boolean()->defaultValue(0)->comment('Выходной в Пт'));
        $this->addColumn('{{%opening_hours}}', 'sat_off', $this->boolean()->defaultValue(0)->comment('Выходной в Сб'));
        $this->addColumn('{{%opening_hours}}', 'sun_off', $this->boolean()->defaultValue(0)->comment('Выходной в Вс'));
    }
}
