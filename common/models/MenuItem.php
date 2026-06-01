<?php

namespace common\models;

use trntv\filekit\behaviors\UploadBehavior;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "menu_item".
 *
 * @property integer $id
 * @property string $name
 * @property integer $menu_section_id
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $description
 * @property string $photo_base_url
 * @property string $photo_path
 * @property boolean $status
 *
 * @property MenuSection $menuSection
 */
class MenuItem extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    public $photo;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'menu_item';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
            BlameableBehavior::className(),
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'photo',
                'pathAttribute' => 'photo_path',
                'baseUrlAttribute' => 'photo_base_url'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', /*'price'*/], 'required'],
            [['menu_section_id', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['price'], 'double'],
            [['description'], 'string'],
            [['status'], 'boolean'],
            [['name', 'photo_base_url', 'photo_path'], 'string', 'max' => 255],
            [['menu_section_id'], 'exist', 'skipOnError' => true, 'targetClass' => MenuSection::className(), 'targetAttribute' => ['menu_section_id' => 'id']],
            [['photo'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'name' => Yii::t('common', 'Name Menu Item'),
            'menu_section_id' => Yii::t('common', 'Menu Section ID'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'description' => Yii::t('common', 'Description'),
            'photo_base_url' => Yii::t('common', 'Photo Base Url'),
            'photo_path' => Yii::t('common', 'Photo Path'),
            'price' => Yii::t('common', 'Price'),
            'status' => Yii::t('common', 'Status'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMenuSection()
    {
        return $this->hasOne(MenuSection::className(), ['id' => 'menu_section_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMenuPortions()
    {
        return $this->hasMany(MenuPortion::className(), ['menu_item_id' => 'id']);
    }
}

