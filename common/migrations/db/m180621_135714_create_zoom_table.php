<?php

use yii\db\Migration;

/**
 * Handles the creation of table `zoom`.
 */
class m180621_135714_create_zoom_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('zoom', [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer(),
            'category_id' => $this->integer(),
            'value' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-zoom-city', '{{%zoom}}', 'city_id');
        $this->addForeignKey('fk-zoom-city_id', '{{%zoom}}', 'city_id', '{{%city}}', 'id');

        $this->createIndex('idx-zoom-category', '{{%zoom}}', 'category_id');
        $this->addForeignKey('fk-zoom-category_id', '{{%zoom}}', 'category_id', '{{%category}}', 'id');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('zoom');
    }
}
