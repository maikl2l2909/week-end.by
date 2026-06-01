<?php

use yii\db\Migration;

/**
 * Handles the creation of table `video`.
 */
class m170727_135438_create_video_table extends Migration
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

        $this->createTable('video', [
            'id' => $this->primaryKey(),
            'business_id' => $this->integer()->notNull(),
            'link' => $this->string(1024),
        ], $tableOptions);

        $this->createIndex('fk_video_business_id', '{{%video}}', 'business_id');
        $this->addForeignKey('fk_video_business', '{{%video}}', 'business_id', '{{%business}}', 'id', 'cascade', 'cascade');

    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('video');
    }
}
