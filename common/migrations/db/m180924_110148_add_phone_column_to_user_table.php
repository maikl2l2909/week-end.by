<?php

class m180924_110148_add_phone_column_to_user_table extends \yii\db\Migration
{
    public function up()
    {
        $this->addColumn(
            '{{%user}}',
            'phone',
            $this
                ->string(19/*+375 (99) 999 99 99*/)
                ->defaultValue(null)
                ->comment('Номер телефона в формате +375 (99) 999 99 99')
        );
    }
    
    public function down()
    {
        $this->dropColumn('{{%user}}', 'phone');
    }
}
