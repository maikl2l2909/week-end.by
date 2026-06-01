<?php

use yii\db\Migration;

use common\models\PlaceType;

class m170718_130812_change_place_type_table extends Migration
{
    public function safeUp()
    {
        $this->dropForeignKey('place_place_type_id_fk', '{{%place}}');
        
        $this->dropColumn('{{%place_type}}', 'created_at');
        $this->dropColumn('{{%place_type}}', 'updated_at');
        
        $this->truncateTable('{{%place_type}}');
        
        $this->insert('{{%place_type}}', [
            'id' => PlaceType::CAFE,
            'name' => 'Кафе',
            'slug' => 'cafe',
        ]);
        
        $this->insert('{{%place_type}}', [
            'id' => PlaceType::RESTAURANT,
            'name' => 'Ресторан',
            'slug' => 'restorany',
        ]);
        
        $this->addForeignKey('place_place_type_id_fk', '{{%place}}', 'place_type_id', '{{%place_type}}', 'id');
    }
}
