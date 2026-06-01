<?php

namespace common\models;

use Yii;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;
use yii\helpers\Url;

use common\models\Category;
use common\models\Cuisine;
use common\models\MetroStation;
use common\models\Amenity;
use frontend\controllers\PropertyController;
use common\models\PlaceType;

class FilterLinks extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 1;
    
    /**
     * @var mixed Виртуальные поля для построения формы для ресторанов и кафе (place)
     */
    public $cuisine_id,
           $metro_station_id,
           $amenity_id,
           $current_open,
           $guest_count,
           $out_of_city;
    
    /**
     * @var mixed Виртуальные поля для построения формы для квартир (property)
     */
    public $name,
           $guests,
           $rooms,
           $cityDistrictsAndNeighbourhoods;
    
    public static function tableName()
    {
        return 'filter_links';
    }

    public function rules()
    {
        return [
            [['city_id', 'group_id', 'link_text', 'query_params', 'alias', 'status', 'category_id'], 'required'],
            [['city_id', 'group_id', 'status', 'click_counter', 'created_at', 'updated_at', 'created_by', 'updated_by', 'category_id', 'business_type_id'], 'integer'],
            [['link_text', 'query_params', 'alias'], 'string', 'max' => 255],
            [['link_text', 'query_params', 'alias'], 'trim'],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => FilterGroup::className(), 'targetAttribute' => ['group_id' => 'id']],
        ];
    }
    
    public function behaviors()
    {
        return [
            BlameableBehavior::class,
            TimestampBehavior::class,
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'city_id' => 'Город',
            'group_id' => 'Группа',
            'link_text' => 'Текст ссылки',
            'query_params' => 'Набор параметров',
            'alias' => 'Алиас',
            'status' => 'Активно',
            'click_counter' => 'Количество кликов',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'category_id' => 'Категория',
            'business_type_id' => 'Подтип бизнеса',
        ];
    }
    
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->prepareQueryParams($this->query_params);
            
            return true;
        }
        
        return false;
    }
    
    public function prepareQueryParams($data)
    {
        $queryParams = rawurldecode($data);
        
        if (preg_match('/^[?|&]/', $queryParams)) {
            $this->query_params = substr($queryParams, 1, strlen($queryParams));
            
            return;
        }
        
        $this->query_params = $queryParams;
    }
    
    public function replaceQueryParams($data, $fieldName = 'q')
    {
        if ( ! $data ) {
            return [];
        }
        
        $className = StringHelper::basename(__CLASS__);
        
        $queryParamsString = http_build_query(
            array_filter(
                $data[$className][$fieldName]
            )
        );
        
        if ( ! empty($queryParamsString) ) {
            $data[$className]['query_params'] = $queryParamsString;
        }
        
        unset($data[$className][$fieldName]);
        
        return $data;
    }
    
    public static function getRandomLinksByCityId($city_id, $category_id, $business_type_id = null, $limit = 10)
    {
        $fields = ['link_text', 'alias'];
        
        $params = [
            'city_id' => $city_id,
            'category_id' => $category_id,
            'business_type_id' => $business_type_id,
            'status'  => self::STATUS_ACTIVE,
        ];
        
        $rand = new Expression('RAND()');
        
        $data = self::find()
                ->where($params)
                ->limit($limit)
                ->orderBy($rand)
                ->all();
        
        return self::runArrayHelperMap($data, $fields);
    }
    
    public static function getGroupLinksByCityId($city_id, $category_id, $business_type_id = null)
    {
        $data = self::find()
            ->select([
                'group_id',
                'link_text',
                'alias',
                'filter_group.name'
            ])
            ->joinWith('group')
            ->where([
                'city_id' => $city_id,
                'filter_links.category_id' => $category_id,
                'filter_links.status'  => self::STATUS_ACTIVE,
            ])
            ->orderBy('link_text ASC')
            ->asArray()->all();

        $data = ArrayHelper::map($data, 'link_text', 'alias', 'name');

        return $data;

        /*$fields = ['link_text', 'alias', 'group.name'];
        
        $params = [
            'city_id' => $city_id,
            'category_id' => $category_id,
            //'business_type_id' => $business_type_id,
            'status'  => self::STATUS_ACTIVE,
        ];
        
        $data = self::find()
                ->where($params)
                ->all();
        
        return self::runArrayHelperMap($data, $fields);*/
    }
    
    private static function runArrayHelperMap($data, $fields)
    {
        $args   = array_merge([$data], $fields);
        $result = @call_user_func_array([ArrayHelper::class, 'map'], $args);
        
        if (false === $result) {
            return [];
        }
        
        return $result;
    }
    
    public static function createUri($citySlug, $categorySlug, $alias)
    {
        return Url::to([
            'filter-links/index',
            'citySlug' => $citySlug,
            'categorySlug' => $categorySlug,
            'alias' => $alias,
        ]);
    }
    
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    public function getGroup()
    {
        return $this->hasOne(FilterGroup::className(), ['id' => 'group_id']);
    }
    
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
    }
    
    public function getCategoryList()
    {
        return Category::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();
    }
    
    public function getCuisineList()
    {
        return Cuisine::find()
            ->select(['name', 'id'])
            ->orderBy('name')
            ->indexBy('id')
            ->column();
    }
    
    public function getMetroStationList()
    {
        return MetroStation::find()
            ->select(['name', 'id'])
            ->orderBy('name')
            ->indexBy('id')
            ->column();
    }
    
    public function getAmenityList()
    {
        return Amenity::find()
            ->select(['name', 'id'])
            ->orderBy('name')
            ->indexBy('id')
            ->column();
    }
    
    public function getDistrictList($cityId)
    {
        $city = City::findOne(['id' => $cityId]);
        
        return PropertyController::getCityDistrictsAndNeighbourhoods($city);
    }
    
    public function getPlaceTypeList()
    {
        return PlaceType::find()
            ->select(['name', 'id'])
            ->orderBy('name')
            ->indexBy('id')
            ->column();
    }
}
