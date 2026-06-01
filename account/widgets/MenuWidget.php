<?php

namespace account\widgets;

use common\models\Category;
use yii\base\Widget;

class MenuWidget extends Widget
{
    public $tpl;
    public $class;
    public $data; // данные из таблицы category
    public $tree; // дерево меню
    public $menuHtml;
    public $categoryIcons;

    public function init()
    {
        parent::init();
        if($this->class === null){
            $this->class = 'categories-ads';
        }
        if($this->tpl === null){
            $this->tpl = 'menu';
        }
        $this->tpl .= '.php';

        if($this->categoryIcons === null) {
            $this->categoryIcons = [
                'property' => 'fa fa-bed',
                'place' => 'fas fa-utensils',
                'stomatology' => 'fa fa-plus-square',
                'homestead' => 'fa fa-home',
                'cafe' => 'fas fa-coffee',
                'longTermRental' => 'fa fa-building',
                'restorany' => 'fas fa-utensils',
                'hotel' => 'fa fa-h-square',
                'real-estate' => 'fa fa-building',
            ];
        }

    }

    public function run()
    {
        $this->data = Category::find()->where(['status' => STATUS_ACTIVE])->indexBy('id')->orderBy('name')->asArray()->all();

        $this->tree = $this->getTree();
        $this->menuHtml = '<div class="' . $this->class . '">';
        $this->menuHtml .= $this->getMenuHtml($this->tree);
        $this->menuHtml .= '</div>';
        return $this->menuHtml;
    }

    /**
     * @return array
     * делает дерево родительских и дочерних елементов массива
     */
    protected function getTree() {
        $tree = [];
        foreach ($this->data as $id=>&$node) {
            if (!$node['parent_id'])
                $tree[$id] = &$node;
            else
                $this->data[$node['parent_id']]['children'][$node['id']] = &$node;
        }
        return $tree;
    }

    protected function getMenuHtml($tree){
        $str = '';
        foreach ($tree as $category) {
            $str .= $this->catToTemplate($category);
        }
        return $str;
    }

    protected function catToTemplate($category){
        ob_start();
        include __DIR__ . '/menu_tpl/' . $this->tpl;
        return ob_get_clean();
    }
}