<?php

namespace backend\controllers;

use common\models\Category;
use common\models\Invoice;
use common\models\StatisticsCityCategory;
use common\models\User;
use Yii;
use backend\models\search\TimelineEventSearch;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\Property;
use backend\models\search\StatisticsCityCategorySearch;
use DateTime;

/**
 * Application timeline controller
 */
class TimelineEventController extends Controller
{
    public $layout = 'common';

    public function beforeAction($action)
    {
        if (Yii::$app->user->can(User::ROLE_SEO)) {
            return $this->redirect(['/seotools/manage']);
        }

        return parent::beforeAction($action);
    }

    /**
     * Lists all TimelineEvent models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TimelineEventSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort = [
            'defaultOrder'=>['created_at'=>SORT_DESC]
        ];

        /*------- данные для виджета --------*/
        $invoiceSubQuery = Invoice::find()
            ->select([
                //'income' => new Expression('(SUM(`invoice`.total / statistics_city_category.exchange_rate_USD) / ' . $groupCountDays . ' * 30)'),
                'income' => new Expression('SUM(`invoice`.total / statistics_city_category.exchange_rate_USD)'),
                'city_id' => new Expression('city.id')
            ])
            ->where([
                'between',
                'paid_at',
                (new \DateTime)->modify('-30 day')->format('Y-m-d'),
                (new \DateTime)->modify('-1 day')->format('Y-m-d')
            ])
            ->leftJoin('period as period', 'period.invoice_id = invoice.id AND period.id = (SELECT MAX(p.id) FROM `period` AS p WHERE period.invoice_id = p.invoice_id )')
            ->leftJoin('business', '`business`.`id` = period.business_id')
            ->leftJoin('city', 'city.id = business.city_id')
            ->leftJoin('statistics_city_category', '
                statistics_city_category.date = invoice.paid_at 
                AND city.id = statistics_city_category.city_id
                AND statistics_city_category.category_id = ' . Property::BUSINESS_CATEGORY)
            ->groupBy('city.id');

        $groupCountDaysWeek = 7;
        $groupCountDaysTwoWeek = 14;
        $groupCountDaysMonth = 30;
        $endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');

        $statisticsCityCategory['week'] = $this->getStatisticsCityCategory((new \DateTime)->modify('-' . $groupCountDaysWeek .  ' day')->format('Y-m-d'), $endDate, $groupCountDaysWeek, $invoiceSubQuery);
        $statisticsCityCategory['twoWeek'] = $this->getStatisticsCityCategory((new \DateTime)->modify('-' . $groupCountDaysTwoWeek .  ' day')->format('Y-m-d'), $endDate, $groupCountDaysTwoWeek, $invoiceSubQuery);
        $statisticsCityCategory['month'] = $this->getStatisticsCityCategory((new \DateTime)->modify('-' . $groupCountDaysMonth .  ' day')->format('Y-m-d'), $endDate, $groupCountDaysMonth, $invoiceSubQuery);

        $totalValuesForWidget['week'] = $this->getTotalValuesForWidget($statisticsCityCategory['week']);
        $totalValuesForWidget['twoWeek'] = $this->getTotalValuesForWidget($statisticsCityCategory['twoWeek']);
        $totalValuesForWidget['month'] = $this->getTotalValuesForWidget($statisticsCityCategory['month']);
        /*-------- конец данных для виджета ---------*/


        /*------- данные для виджета "По категориям" ---------------*/


        $periodCategoryWidget = Yii::$app->request->queryParams['periodCategoryWidget'] ?? 'month';

        switch ($periodCategoryWidget) {
            case 'week' : {
                $startDate = (new \DateTime)->modify('-7 day')->format('Y-m-d');
                $endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                $groupCountDays = 7;
            }; break;
            case 'previous1week' : {
                $startDate = (new \DateTime)->modify('Monday last week')->format('Y-m-d');
                $endDate = (new \DateTime)->modify('Monday last week +6 day')->format('Y-m-d');
                $groupCountDays = 7;
            }; break;
            case 'previous2week' : {
                $startDate = (new \DateTime)->modify('Monday last week last week')->format('Y-m-d');
                $endDate = (new \DateTime)->modify('Monday last week last week +6 day')->format('Y-m-d');
                $groupCountDays = 7;
            }; break;
            case 'month' : {
                $startDate = (new \DateTime)->modify('-30 day')->format('Y-m-d');
                $endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                $groupCountDays = 30;
            }; break;
            case 'previous1month' : {
                $startDate = (new \DateTime)->modify('first day of last month')->format('Y-m-d');
                $endDate  = (new \DateTime)->modify('last day of last month')->format('Y-m-d');
                $groupCountDays = 30;
            }; break;
            case 'previous2month' : {
                $startDate = (new \DateTime)->modify('first day of -2 month')->format('Y-m-d');
                $endDate  = (new \DateTime)->modify('last day of -2 month')->format('Y-m-d');
                $groupCountDays = 30;
            }; break;
            default : {
                $startDate = (new \DateTime)->modify('-30 day')->format('Y-m-d');
                $endDate = (new \DateTime)->modify('-1 day')->format('Y-m-d');
                $groupCountDays = 30;
            }; break;
        }

        $activeCategories = ArrayHelper::getColumn(Category::getСompletedActiveCategories(), 'id');

        $invoiceCategorySubQuery = Invoice::find()
            ->select([
                //'income' => new Expression('(SUM(`invoice`.total / statistics_city_category.exchange_rate_USD) / ' . $groupCountDays . ' * 30)'),
                'income' => new Expression('SUM(`invoice`.total / statistics_city_category.exchange_rate_USD)'),
                'invoicePaidAt' => new Expression('invoice.paid_at'),
                'businessCityId' => new Expression('business.city_id'),
                'category_id' => new Expression('category.id'),
            ])
            ->where(['between', 'paid_at', $startDate, $endDate])
            ->leftJoin('period as period', 'period.invoice_id = invoice.id AND period.id = (SELECT MAX(p.id) FROM `period` AS p WHERE period.invoice_id = p.invoice_id )')
            ->leftJoin('business', '`business`.`id` = period.business_id')
            ->leftJoin('statistics_city_category', '
                statistics_city_category.date = invoice.paid_at 
                AND business.city_id = statistics_city_category.city_id
                AND statistics_city_category.category_id = business.category_id')
            ->leftJoin('category', "`category`.`id` = `business`.`category_id`")
            ->groupBy(['business.city_id', 'invoicePaidAt', 'category_id'])
        ;

        $statisticCategories = Category::find()
            ->select([
                'category.id',
                'category.name',
                'adCost' => new Expression('SUM(`statistics_city_category`.`yandex_direct_cost` + `statistics_city_category`.`google_adwords_cost`)'),
                'income' => new Expression('SUM(income)')
            ])
            ->leftJoin('statistics_city_category', "`statistics_city_category`.`category_id` = `category`.`id` AND (`statistics_city_category`.`date` BETWEEN '{$startDate}' AND '{$endDate}')")
            ->leftJoin(['invoiceTable' => $invoiceCategorySubQuery], '
                invoiceTable.category_id = `category`.`id` 
                AND invoiceTable.invoicePaidAt = `statistics_city_category`.`date` 
                AND invoiceTable.businessCityId = `statistics_city_category`.`city_id`')
            ->where(['in', 'category.id', $activeCategories])
            ->groupBy('category.id')
            ->all()
        ;

        $totalValuesForCategoryWidget = [
            'totalIncome' => array_sum(ArrayHelper::getColumn($statisticCategories, 'income')),
            'totalAdCost' => array_sum(ArrayHelper::getColumn($statisticCategories, 'adCost')),
        ];
        /*-------- конец данных для виджета "По категориям" ---------*/


        $later30 = (new DateTime())->modify('-30 day')->format('Y-m-d');
        $later7 = (new DateTime())->modify('-7 day')->format('Y-m-d');
        $later1 = (new DateTime())->modify('-1 day')->format('Y-m-d');
        $today = (new DateTime())->format('Y-m-d');

        $amountsPerDayData['30'] =  Invoice::find()->where(['between', 'paid_at', $later30, $later1])->sum('total');
        $amountsPerDayData['7'] =  Invoice::find()->where(['between', 'paid_at', $later7, $later1])->sum('total');
        $amountsPerDayData['1'] =  Invoice::find()->where(['between', 'paid_at', $today, $today])->sum('total');

        $amountsPerDay = Invoice::find()
            ->where([
                'between',
                'paid_at',
                $later30,
                $today
            ])
            ->select(['SUM(`total`) AS amountDay', '`paid_at` AS day'])
            ->orderBy('paid_at')
            ->groupBy('paid_at')
            ->all();



        /* Данные для виджета Поступления/реклама --------------------------------------------------------------------*/

        /******* ПО МЕСЯЦАМ : *******/
            // 30 дней
        $startDate30days = (new \DateTime)->modify('-30 day')->format('Y-m-d');
        $endDate30days = (new \DateTime)->modify('-1 day')->format('Y-m-d');
        $income30days = Invoice::find()->where(['between', 'paid_at', $startDate30days, $endDate30days])->sum('total');
        $income30daysUSD = Invoice::find()
            ->leftJoin('statistics_city_category', 'statistics_city_category.date = invoice.paid_at AND
            statistics_city_category.id = (SELECT MAX(s.id) FROM statistics_city_category s WHERE statistics_city_category.date = s.date)')
            ->where(['between', 'paid_at', $startDate30days, $endDate30days])
            ->sum('total / statistics_city_category.exchange_rate_USD');
        $advertisingCost30days = StatisticsCityCategory::find()->where(['between', 'date', $startDate30days, $endDate30days])
            ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD');
        $advertisingCost30daysUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDate30days, $endDate30days])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

            // прошлый месяц
        $startDatePrevious1Month = (new \DateTime)->modify('first day of last month')->format('Y-m-d');
        $endDatePrevious1Month  = (new \DateTime)->modify('last day of last month')->format('Y-m-d');
        $incomePrevious1Month = Invoice::find()->where(['between', 'paid_at', $startDatePrevious1Month, $endDatePrevious1Month])->sum('total');
        $incomePrevious1MonthUSD = Invoice::find()
            ->leftJoin('statistics_city_category', 'statistics_city_category.date = invoice.paid_at AND
            statistics_city_category.id = (SELECT MAX(s.id) FROM statistics_city_category s WHERE statistics_city_category.date = s.date)')
            ->where(['between', 'paid_at', $startDatePrevious1Month, $endDatePrevious1Month])
            ->sum('total / statistics_city_category.exchange_rate_USD');
        $advertisingCostPrevious1Month = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious1Month, $endDatePrevious1Month])
            ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD');
        $advertisingCostPrevious1MonthUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious1Month, $endDatePrevious1Month])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

            // позапрошлый месяц
        $startDatePrevious2Month = (new \DateTime)->modify('first day of -2 month')->format('Y-m-d');
        $endDatePrevious2Month  = (new \DateTime)->modify('last day of -2 month')->format('Y-m-d');
        $incomePrevious2Month = Invoice::find()->where(['between', 'paid_at', $startDatePrevious2Month, $endDatePrevious2Month])->sum('total');
        $incomePrevious2MonthUSD = Invoice::find()
            ->leftJoin('statistics_city_category', 'statistics_city_category.date = invoice.paid_at AND 
            statistics_city_category.id = (SELECT MAX(s.id) FROM statistics_city_category s WHERE statistics_city_category.date = s.date)')
            ->where(['between', 'paid_at', $startDatePrevious2Month, $endDatePrevious2Month])
            ->sum('total / statistics_city_category.exchange_rate_USD');
        $advertisingCostPrevious2Month = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious2Month, $endDatePrevious2Month])
            ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD');
        $advertisingCostPrevious2MonthUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious2Month, $endDatePrevious2Month])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

        /******** ПО НЕДЕЛЯМ : *********/
            // 7 дней
        $startDate7days = (new \DateTime)->modify('-7 day')->format('Y-m-d');
        $endDate7days = (new \DateTime)->modify('-1 day')->format('Y-m-d');
        $advertisingCost7days = StatisticsCityCategory::find()->where(['between', 'date', $startDate7days, $endDate7days])
            ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней
        $advertisingCost7daysUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDate7days, $endDate7days])
                ->sum('(google_adwords_cost + yandex_direct_cost)') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней

            // прошлая неделя
        $startDatePrevious1Week = (new \DateTime)->modify('Monday last week')->format('Y-m-d');
        $endDatePrevious1Week = (new \DateTime)->modify('Monday last week +6 day')->format('Y-m-d');
        $advertisingCostPrevious1Week = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious1Week, $endDatePrevious1Week])
            ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней
        $advertisingCostPrevious1WeekUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious1Week, $endDatePrevious1Week])
                ->sum('(google_adwords_cost + yandex_direct_cost)') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней

            // позапрошлая неделя
        $startDatePrevious2Week = (new \DateTime)->modify('Monday last week last week')->format('Y-m-d');
        $endDatePrevious2Week = (new \DateTime)->modify('Monday last week last week +6 day')->format('Y-m-d');
        $advertisingCostPrevious2Week = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious2Week, $endDatePrevious2Week])
                ->sum('(google_adwords_cost + yandex_direct_cost) * exchange_rate_USD') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней
        $advertisingCostPrevious2WeekUSD = StatisticsCityCategory::find()->where(['between', 'date', $startDatePrevious2Week, $endDatePrevious2Week])
                ->sum('(google_adwords_cost + yandex_direct_cost)') / 7 * 30; // данные за 7 дней эстраполированные на 30 дней


        $dataForIncomeWidget = [
            'income30days' => $income30days,
            'income30daysUSD' => $income30daysUSD,
            'advertisingCost30days' => $advertisingCost30days,
            'advertisingCost30daysUSD' => $advertisingCost30daysUSD,
            'incomePrevious1Month' => $incomePrevious1Month,
            'incomePrevious1MonthUSD' => $incomePrevious1MonthUSD,
            'advertisingCostPrevious1Month' => $advertisingCostPrevious1Month,
            'advertisingCostPrevious1MonthUSD' => $advertisingCostPrevious1MonthUSD,
            'incomePrevious2Month' => $incomePrevious2Month,
            'incomePrevious2MonthUSD' => $incomePrevious2MonthUSD,
            'advertisingCostPrevious2Month' => $advertisingCostPrevious2Month,
            'advertisingCostPrevious2MonthUSD' => $advertisingCostPrevious2MonthUSD,
            'advertisingCost7days' => $advertisingCost7days,
            'advertisingCost7daysUSD' => $advertisingCost7daysUSD,
            'advertisingCostPrevious1Week' => $advertisingCostPrevious1Week,
            'advertisingCostPrevious1WeekUSD' => $advertisingCostPrevious1WeekUSD,
            'advertisingCostPrevious2Week' => $advertisingCostPrevious2Week,
            'advertisingCostPrevious2WeekUSD' => $advertisingCostPrevious2WeekUSD,

            'startDatePrevious1Month' => $startDatePrevious1Month,
            'endDatePrevious1Month' => $endDatePrevious1Month,
            'startDatePrevious2Month' => $startDatePrevious2Month,
            'endDatePrevious2Month' => $endDatePrevious2Month,

            'startDatePrevious1Week' => $startDatePrevious1Week,
            'endDatePrevious1Week' => $endDatePrevious1Week,
            'startDatePrevious2Week' => $startDatePrevious2Week,
            'endDatePrevious2Week' => $endDatePrevious2Week,
        ];

        /* Конец данных для виджета Поступления/реклама --------------------------------------------------------------*/

        // данные для виджета рекламы
        $advertisingCostPerDay = StatisticsCityCategory::find()
            ->select([
                'advertisingCost' => 'SUM(ROUND((google_adwords_cost + yandex_direct_cost)))',
                'date'
            ])
            ->where(['between', 'date', $startDate30days, (new \DateTime)->modify('today')->format('Y-m-d')])
            ->groupBy('date')
            ->indexBy('date')
            ->orderBy('date')
            ->column();

        $advertisingCostPer30Days = StatisticsCityCategory::find()
            ->where(['between', 'date', $startDate30days, $endDate30days])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

        $advertisingCostPer7Days = StatisticsCityCategory::find()
            ->where(['between', 'date', $startDate7days, $endDate7days])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

        $advertisingCostDay = StatisticsCityCategory::find()
            ->where(['date' => (new \DateTime)->modify('today')->format('Y-m-d')])
            ->sum('(google_adwords_cost + yandex_direct_cost)');

        $amountAdvertisingCostPer30Days = round($advertisingCostPer30Days);
        $amountAdvertisingCostPer7Days = round($advertisingCostPer7Days);
        $amountAdvertisingCostToday = round($advertisingCostDay);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'statisticsCityCategory' => $statisticsCityCategory,
            'totalValuesForWidget' => $totalValuesForWidget,

            'dataForIncomeWidget' => $dataForIncomeWidget,

            // данные для виджета "Платежи"
            'amountsPerDay' => $amountsPerDay,
            'amountsPerDayData' => $amountsPerDayData,

            // данные для виджета "По категориям"
            'periodCategoryWidget' => $periodCategoryWidget,
            'statisticCategories' => $statisticCategories,
            'totalValuesForCategoryWidget' => $totalValuesForCategoryWidget,

            // виджет РЕКЛАМА
            'amountAdvertisingCostToday' => $amountAdvertisingCostToday,
            'amountAdvertisingCostPer7Days' => $amountAdvertisingCostPer7Days,
            'amountAdvertisingCostPer30Days' => $amountAdvertisingCostPer30Days,
            'advertisingCostPerDay' => $advertisingCostPerDay
        ]);
    }

    public function getStatisticsCityCategory($startDate, $endDate, $groupCountDays, $invoiceSubQuery)
    {
        return StatisticsCityCategory::find()
            ->select([
                'cityName' => 'city.name',
                'conversion' => new Expression('(sum(statistics_city_category.goal_visits) / sum(statistics_city_category.visits))'),
                'paid_listings' => new Expression('AVG(paid_listings)'),
                'total_listings' => new Expression('AVG(total_listings)'),
                'positions_cost' => new Expression('AVG(positions_cost)'),
                // прим. за 7 дней  -> ((сумма Целевых визитов за 7 дней) / 7 * 30) / (среднее количество платных объявлений за 7 дней).
                'sumGoalVisitsPerMonth' => new Expression ('(sum(statistics_city_category.goal_visits) / ' . $groupCountDays . ' * 30)'),
                'advertisingCost' => new Expression ('(SUM(google_adwords_cost + yandex_direct_cost) / ' . $groupCountDays . ' * 30)'),
                'income' // поступления
            ])
            ->leftJoin('city', '`city`.`id` = `statistics_city_category`.`city_id`')
            ->leftJoin(['invoiceTable' => $invoiceSubQuery], 'invoiceTable.city_id = statistics_city_category.city_id')
            ->where(['between', 'date', $startDate, $endDate])
            ->andWhere(['category_id' => Property::BUSINESS_CATEGORY])
            ->groupBy('city.id')
            ->all();

    }

    public function getTotalValuesForWidget($statisticsCityCategory)
    {
        return [
            'totalPaidListings' => array_sum(ArrayHelper::getColumn($statisticsCityCategory, 'paid_listings')),
            'totalListings' => array_sum(ArrayHelper::getColumn($statisticsCityCategory, 'total_listings')),
            'totalPositionsPost' => array_sum(ArrayHelper::getColumn($statisticsCityCategory, 'positions_cost')),
            'totalIncome' => array_sum(ArrayHelper::getColumn($statisticsCityCategory, 'income')),
            'totalAdvertisingCost' => array_sum(ArrayHelper::getColumn($statisticsCityCategory, 'advertisingCost')),
        ];
    }
}
