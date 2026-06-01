<?php

use yii\db\Migration;

class m170717_092555_rename_column_keywords_in_meta_table extends Migration
{
    public function up()
    {
        $this->renameColumn('meta', 'keywords', 'h1_heading');
    }
}
