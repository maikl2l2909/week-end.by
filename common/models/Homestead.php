<?php

namespace common\models;

use common\components\sms\Phone;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "homestead".
 *
 * @property integer $id
 * @property integer $position
 * @property integer $business_id
 * @property string $slug
 * @property string $name
 * @property string $address
 * @property string $description
 * @property string $email
 * @property integer $guests
 * @property integer $price_per_guest
 * @property integer $price_per_house
 * @property double $lat
 * @property double $lng
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 *
 * @property Business $business
 */
class Homestead extends \yii\db\ActiveRecord
{
    const BUSINESS_CATEGORY = 4;

    public $metricView;
    public $metricClick;

    /**
     * @var array
     */
    public $photos;

    /**
     * @var int
     */
    public $phone;

    /**
     * Виртуальные поля. Перенесены в таблицу business.
     *
     * @var int
     * @var int
     * @var int
     */
    public $city_id,
           $client_id,
           $status;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'homestead';
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (!isset($this->business)) {
            $modelBusiness = new Business();
            $modelBusinessPhone = new BusinessPhone();
            $modelVideo = new Video();
            $modelBusiness->client_id = \Yii::$app->user->identity->client->id;

            $post = Yii::$app->request->post();

            $modelBusiness->load($post);
            $modelBusiness->category_id = Business::CATEGORY_HOMESTEAD;
            $modelBusiness->business_object_id = $this->id;
            $modelBusiness->save();

            $this->updateAttributes(['business_id' => $modelBusiness->id]);

            if (!CategoryUser::find()->where(['user_id' => Yii::$app->user->id])->andWhere(['category_id' => Business::CATEGORY_HOMESTEAD])->one()) {
                $categoryUser = new CategoryUser();
                $categoryUser->user_id = Yii::$app->user->id;
                $categoryUser->category_id = Business::CATEGORY_HOMESTEAD;
                $categoryUser->save();
            }

            if($modelBusinessPhone->load($post)) {
                if($modelBusinessPhone->viberPhone != '') {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->viberPhone);
                    $newModelBusinessPhone->type = BusinessPhone::VIBER;
                    $newModelBusinessPhone->save();
                }

                if($modelBusinessPhone->whatsAppPhone != '') {
                    $newModelBusinessPhone = new BusinessPhone();
                    $newModelBusinessPhone->business_id = $modelBusiness->id;
                    $newModelBusinessPhone->phone = Phone::normalizeNumberBelarus($modelBusinessPhone->whatsAppPhone);
                    $newModelBusinessPhone->type = BusinessPhone::WHATSAPP;
                    $newModelBusinessPhone->save();
                }

                if (isset($modelBusinessPhone['phone']) && $modelBusinessPhone['phone']) {
                    foreach ($modelBusinessPhone['phone'] as $phone) {
                        if ($phone != '') {
                            $modelBusinessPhone = new BusinessPhone();
                            $modelBusinessPhone->business_id = $modelBusiness->id;
                            $modelBusinessPhone->phone = Phone::normalizeNumberBelarus($phone);
                            $modelBusinessPhone->type = BusinessPhone::PHONE;
                            $modelBusinessPhone->save();
                        }
                    }
                }
            }

            if ($this->position) {
                $newPosition = BusinessPosition::find()->where(['city_id' => $modelBusiness->city_id, 'category_id' => Homestead::BUSINESS_CATEGORY])->andWhere(['type' => $this->position])->one();
                if ($newPosition->unique == 1) {
                    $newPosition->business_id = $modelBusiness->id;
                    $newPosition->save();
                }
            }

            // Сохраняем видео
            if($modelVideo->load($post)) {
                if($modelVideo->link != '') {
                    $modelVideoNew = new Video();
                    $modelVideoNew->business_id = $modelBusiness->id;
                    $modelVideoNew->link = $modelVideo->link;
                    $modelVideoNew->save();
                }
            }
        }

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['position', 'business_id', 'guests', 'price_per_guest', 'price_per_house'], 'integer'],
            [['name', 'address', 'guests'], 'required'],
            [['description'], 'string'],
            [['lat', 'lng'], 'number'],
            [['slug', 'name', 'address'], 'string', 'max' => 255],
            [['email'], 'string', 'max' => 50],
            [['business_id'], 'exist', 'skipOnError' => true, 'targetClass' => Business::className(), 'targetAttribute' => ['business_id' => 'id']],
            [['rent_hall'], 'boolean'],
            [['photos'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID Homestead'),
            'position' => Yii::t('common', 'Position'),
            'business_id' => Yii::t('common', 'ID Business'),
            'slug' => Yii::t('common', 'Slug'),
            'name' => Yii::t('common', 'Name'),
            'address' => Yii::t('common', 'Address'),
            'description' => Yii::t('common', 'Description'),
            'email' => Yii::t('common', 'Email'),
            'guests' => Yii::t('common', 'Guests'),
            'price_per_guest' => Yii::t('common', 'Price Per Guest'),
            'price_per_house' => Yii::t('common', 'Price Per House'),
            'lat' => Yii::t('common', 'Lat'),
            'lng' => Yii::t('common', 'Lng'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(Business::className(), ['id' => 'business_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\HomesteadQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\HomesteadQuery(get_called_class());
    }

    /**
     * Размер шрифта в зависимости от кол-ва символов
     *
     * @return string
     */
    public function emailFontSize()
    {
        $length = strlen($this->email);
        $fontSize = 24;

        if ($length <= 20) {
            $fontSize = 20;
        } elseif ($length <= 24) {
            $fontSize = 18;
        } elseif ($length > 24) {
            $fontSize = 16;
        }

        return 'font-size:' . $fontSize . 'px';
    }
}
