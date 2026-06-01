<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%category}}`.
 */
class m200505_064544_add_parent_id_column_to_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('category', 'parent_id', $this->integer()->defaultValue(null));
        $this->addColumn('category', 'created_at', $this->integer()->notNull()->defaultValue(0));
        $this->addColumn('category', 'updated_at', $this->integer()->null());
        $this->addColumn('category', 'created_by', $this->integer());
        $this->addColumn('category', 'updated_by', $this->integer()->null());
        $this->addForeignKey(
            'fk-category-parent_id',
            'category',
            'parent_id',
            'category',
            'id',
            'CASCADE',
            'RESTRICT'

        );
        $this->insert('{{%category}}', [
            'name' => 'Недвижимость',
            'name_eng' => 'real-estate',
            'status' => 1,
            'parent_id' => null
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-category-parent_id', 'category');

        $this->delete('{{%category}}', ['name_eng' => 'real-estate']);
        $this->dropColumn('category', 'parent_id');
        $this->dropColumn('category', 'created_at');
        $this->dropColumn('category', 'updated_at');
        $this->dropColumn('category', 'created_by');
        $this->dropColumn('category', 'updated_by');
    }
}
