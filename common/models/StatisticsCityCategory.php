<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "statistics_city_category".
 *
 * @property int $id
 * @property string $date
 * @property int $city_id
 * @property int $category_id
 * @property int $goal_visits
 * @property int $visits
 * @property int $paid_listings
 * @property int $total_listings
 * @property double $sumGoalVisitsPerMonth
 * @property double $avgPaidListings
 * @property double $positions_cost
 * @property double $income
 * @property double $advertisingCost
 * @property string $cityName
 * @property double $conversion
 * @property double $google_adwords_cost
 * @property double $yandex_direct_cost
 * @property int $yandex_direct_clicks
 * @property int $google_adwords_clicks
 *
 * @property Category $category
 * @property City $city
 */
class StatisticsCityCategory extends \yii\db\ActiveRecord
{
    public $cityName;
    public $conversion;
    public $sumGoalVisitsPerMonth;
    public $avgPaidListings;
    public $income;
    public $advertisingCost;

    /**
     * @var string $groupBy   Режим группировки (day, week, month)
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */

    public
        $groupBy,
        $startDate,
        $endDate
    ;

    /**
     * @var string Дата начала жизни отчёта в формате Y-m-d (должна быть
     *             на один день меньше, так как будет переметка modify('+1 day') из-за
     *             заполненности таблицы)
     */
    public static $beginDate = '2019-04-01';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'statistics_city_category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'city_id'], 'required'],
            [['cityName'], 'string'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['city_id', 'category_id', 'goal_visits', 'visits', 'paid_listings', 'total_listings', 'google_adwords_clicks', 'yandex_direct_clicks'], 'integer'],
            [['positions_cost', 'conversion', 'google_adwords_cost', 'yandex_direct_cost', 'income', 'advertisingCost'], 'number'],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date' => 'Дата',
            'city_id' => 'City ID',
            'category_id' => 'Category ID',
            'goal_visits' => 'Целевые визиты',
            'visits' => 'Визиты',
            'positions_cost' => 'Стоимость позиций',
            'paid_listings' => 'Платные Объявления',
            'total_listings' => 'Всего объявлений',
            'google_adwords_clicks' => 'Клики google adwords',
            'yandex_direct_clicks' => 'Клики yandex direct',
            'google_adwords_cost' => 'Стоимость рекламы google adwords, $',
            'yandex_direct_cost' => 'Стоимость рекламы yandex direct, $',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }

    /**
     * Получит сегодняшную дату
     *
     * @return \DateTime
     */
    private static function getTodayDate()
    {
        return new \DateTime(
            date('Y-m-d')
        );
    }

    /**
     * Получит последнюю дату из таблицы {{%statistics_city_category}} или дату начала
     * жизни отчёта, если последней даты нет в таблице
     *
     * @return \DateTime
     */
    private static function getLastDate(int $cityId)
    {
        $lastDate = (new \yii\db\Query)
            ->from('{{%statistics_city_category}}')
            ->select('date')
            ->where(['city_id' => $cityId])
            ->orderBy(['date' => SORT_DESC])
            ->limit(1)
            ->scalar()
        ;

        return new \DateTime($lastDate ?: self::$beginDate);
    }

    /**
     * Вставляет следующие даты в таблицу {{%statistics_city_category}} или заполняет
     * с начала периода жизни отчёта
     *
     * @param int $cityId
     *
     * @return void
     */
    public static function insertNextRows(int $cityId)
    {
        $todayDate = self::getTodayDate();
        $lastDate = self::getLastDate($cityId);

        if ($todayDate > $lastDate) {
            // rewind to next day for start date
            $lastDate->modify('+1 day');

            // add 7 days and rewind last day to 23:59:59 for end date
            $todayDate->modify('+8 day -1 second');

            $dateInterval = new \DateInterval('P1D');
            $datePeriod = new \DatePeriod($lastDate, $dateInterval, $todayDate);

            $activeCategories = ArrayHelper::getColumn(Category::find()->hasNoChildren()->all(), 'id');

            $rows = [];

            foreach ($datePeriod as $date) {
                foreach ($activeCategories as $activeCategory) {
                    $rows[] = [$cityId, $date->format('Y-m-d'), $activeCategory];
                }
            }

            \Yii::$app->db
                ->createCommand()
                ->batchInsert('{{%statistics_city_category}}', ['city_id', 'date', 'category_id'], $rows)
                ->execute()
            ;
        }
    }
}
