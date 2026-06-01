<?php

use yii\db\Migration;
use common\models\Business;
use common\models\Amenity;

class m170706_143237_add_data_to_amenities_table extends Migration
{
    public function up()
    {   
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Детская комната',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Парковка',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Доставка',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Кальян',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Караоке',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Терраса',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Живая музыка',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
        
        $this->insert('{{%amenities}}', [            
            'category_id' => Business::CATEGORY_PLACE,
            'name'        => 'Живая музыка и танцпол',
            'active'      => Amenity::ACTIVE,
            'created_at'  => time(),
            'updated_at'  => time(),
            'created_by'  => 68,
            'updated_by'  => 68,
        ]);
    }

    public function down()
    {
        return true;
    }
}
