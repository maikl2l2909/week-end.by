<?php

use yii\db\Migration;

class m170328_123228_stomatology_opening_hours extends Migration
{
    public function up()
    {
        $this->createTable('stomatology_opening_hours', [
            'stomatology_id' => 'INT(6) UNSIGNED NOT NULL PRIMARY KEY',

            'mon_from' => $this->string(10)->notNull()->comment('Понедельник С'),
            'mon_to' => $this->string(10)->notNull()->comment('Понедельник До'),

            'tue_from' => $this->string(10)->notNull()->comment('Вторник С'),
            'tue_to' => $this->string(10)->notNull()->comment('Вторник До'),

            'wed_from' => $this->string(10)->notNull()->comment('Среда С'),
            'wed_to' => $this->string(10)->notNull()->comment('Среда До'),

            'thu_from' => $this->string(10)->notNull()->comment('Четверг С'),
            'thu_to' => $this->string(10)->notNull()->comment('Четверг До'),

            'fri_from' => $this->string(10)->notNull()->comment('Пятница С'),
            'fri_to' => $this->string(10)->notNull()->comment('Пятница До'),

            'sat_from' => $this->string(10)->notNull()->comment('Суббота С'),
            'sat_to' => $this->string(10)->notNull()->comment('Суббота До'),

            'sun_from' => $this->string(10)->notNull()->comment('Воскресение С'),
            'sun_to' => $this->string(10)->notNull()->comment('Воскресение До'),
        ]);
    }

    public function down()
    {
        echo "m170328_123228_stomatology_opening_hours cannot be reverted.\n";

        return false;
    }

    /*
    // Use safeUp/safeDown to run migration code within a transaction
    public function safeUp()
    {
    }

    public function safeDown()
    {
    }
    */
}
