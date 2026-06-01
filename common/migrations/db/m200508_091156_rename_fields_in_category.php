<?php

use yii\db\Migration;

/**
 * Class m200508_091156_rename_fields_in_category
 */
class m200508_091156_rename_fields_in_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->update('category', ['name' => 'Квартиры на сутки'], ['name_eng' => 'property']);
        $this->update('category', ['name' => 'Кафе и Рестораны'], ['name_eng' => 'place']);
        $this->update('category', ['name' => 'Гостиницы'], ['name_eng' => 'hotel']);
        $this->update('category', ['name' => 'Загородные дома'], ['name_eng' => 'homestead']);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->update('category', ['name' => 'Квартиры'], ['name_eng' => 'property']);
        $this->update('category', ['name' => 'Рестораны'], ['name_eng' => 'place']);
        $this->update('category', ['name' => 'Отели'], ['name_eng' => 'hotel']);
        $this->update('category', ['name' => 'Усадьбы'], ['name_eng' => 'homestead']);
    }
}
