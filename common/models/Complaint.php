<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * @property int $id
 * @property int $business_id
 * @property int $report_type
 * @property int $created_at
 */
class Complaint extends ActiveRecord
{
    const REPORT_NOT_PLACE   = 1;
    const REPORT_NOT_HOUSE   = 2;
    const REPORT_BAD_CONTENT = 3;
    const REPORT_BAD_PHOTO   = 4;
    
    public static function tableName()
    {
        return '{{%complaints}}';
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'updatedAtAttribute' => false,
            ]
        ];
    }
    
    public function rules()
    {
        return [
            [['business_id', 'report_type', 'created_at'], 'required'],
            [['business_id', 'report_type', 'created_at'], 'integer'],
        ];
    }
    
    public static function getPropertyComplaints()
    {
        return [
            self::REPORT_NOT_PLACE   => Yii::t('common', 'This listing should not be on site'),
            self::REPORT_NOT_HOUSE   => Yii::t('common', 'This is not an accommodation'),
            self::REPORT_BAD_CONTENT => Yii::t('common', 'Inappropriate content or spam'),
            self::REPORT_BAD_PHOTO   => Yii::t('common', 'Inappropriate or deceptive photo'),
        ];
    }
    
    public static function getComplaintsList($businessId)
    {
        $list = self::find()
            ->select(['report_type', 'id'])
            ->where(['business_id' => $businessId])
            ->column();

        return array_count_values($list);
    }
}
