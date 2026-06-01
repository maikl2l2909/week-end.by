<?php

namespace backend\services;

use Google\AdsApi\AdWords\AdWordsSession;
use Google\AdsApi\AdWords\AdWordsServices;
/*use Google\AdsApi\AdWords\v201802\cm\OrderBy;
use Google\AdsApi\AdWords\v201802\cm\Selector;
use Google\AdsApi\AdWords\v201802\cm\SortOrder;
use Google\AdsApi\AdWords\v201802\cm\CampaignService;
use Google\AdsApi\AdWords\v201802\cm\Campaign;
use Google\AdsApi\AdWords\v201802\cm\ReportDefinitionReportType;
use Google\AdsApi\AdWords\v201802\cm\Predicate;
use Google\AdsApi\AdWords\v201802\cm\PredicateOperator;
use Google\AdsApi\AdWords\v201802\cm\DateRange;
use Google\AdsApi\AdWords\Reporting\v201802\DownloadFormat;
use Google\AdsApi\AdWords\Reporting\v201802\ReportDefinition;
use Google\AdsApi\AdWords\Reporting\v201802\ReportDefinitionDateRangeType;
use Google\AdsApi\AdWords\Reporting\v201802\ReportDownloader;*/
use Google\AdsApi\AdWords\v201809\cm\OrderBy;
use Google\AdsApi\AdWords\v201809\cm\Selector;
use Google\AdsApi\AdWords\v201809\cm\SortOrder;
use Google\AdsApi\AdWords\v201809\cm\CampaignService;
use Google\AdsApi\AdWords\v201809\cm\Campaign;
use Google\AdsApi\AdWords\v201809\cm\ReportDefinitionReportType;
use Google\AdsApi\AdWords\v201809\cm\Predicate;
use Google\AdsApi\AdWords\v201809\cm\PredicateOperator;
use Google\AdsApi\AdWords\v201809\cm\DateRange;
use Google\AdsApi\AdWords\Reporting\v201809\DownloadFormat;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDefinition;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDefinitionDateRangeType;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDownloader;
use Google\AdsApi\AdWords\ReportSettingsBuilder;
use common\helpers\TsvParser;
use yii\helpers\ArrayHelper;

class GoogleAdWordsService
{
    /**
     * @var AdWordsSession $adWordsSession
     * @var AdWordsServices $adWordsServices
     */
    public $adWordsSession,
           $adWordsServices;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param AdWordsSession $adWordsSession
     * @param AdWordsServices $adWordsServices
     */
    public function __construct(AdWordsSession $adWordsSession, AdWordsServices $adWordsServices)
    {
        $this->adWordsSession = $adWordsSession;
        $this->adWordsServices = $adWordsServices;
    }
    
    /**
     * Получит список рекламных кампаний
     * 
     * @return Campaign[]
     */
    public function getCampaigns()
    {
        $campaignService = $this->adWordsServices->get($this->adWordsSession, CampaignService::class);
        
        $selector = new Selector;
        $selector->setFields(['Id', 'Name']);
        $selector->setOrdering([new OrderBy('Id', SortOrder::ASCENDING)]);
        
        $campaignPage = $campaignService->get($selector);
        
        return $campaignPage->getEntries();
    }
    
    /**
     * Получит клики по заданным кампания с группировкой по дате
     * 
     * @param array $campaignIds
     * 
     * @return array
     */
    public function getClicks(array $campaignIds)
    {
        $selector = new Selector;
        
        $selector->setFields(['Date', 'Clicks']);
        
        $selector->setPredicates([
            new Predicate('CampaignId', PredicateOperator::IN, $campaignIds),
        ]);
        
        $startDate = (new \DateTime)->modify('-7 days')->format('Y-m-d');
        $endDate = (new \DateTime)->format('Y-m-d');
        
        $selector->setDateRange(
            new DateRange($startDate, $endDate)
        );
        
        $reportDefinition = new ReportDefinition;
        $reportDefinition->setSelector($selector);
        $reportDefinition->setReportName(uniqid());
        $reportDefinition->setDateRangeType(ReportDefinitionDateRangeType::CUSTOM_DATE);
        $reportDefinition->setReportType(ReportDefinitionReportType::CAMPAIGN_PERFORMANCE_REPORT);
        $reportDefinition->setDownloadFormat(DownloadFormat::TSV);
        
        $reportDownloader = new ReportDownloader($this->adWordsSession);
        
        $reportSettingsOverride = (new ReportSettingsBuilder)
            ->skipReportHeader(true)
            ->skipReportSummary(true)
            ->build()
        ;
        
        $reportDownloadResult = $reportDownloader->downloadReport($reportDefinition, $reportSettingsOverride);
        
        $raw = $reportDownloadResult->getAsString();
        
        $data = TsvParser::rawToArray($raw);
        
        # /group by date & counting clicks
        $result = [];
        
        foreach ($data as $item) {
            if (isset($result[$item['Day']])) {
                $result[$item['Day']]['Clicks'] += $item['Clicks'];
                
                continue;
            }
            
            $result[$item['Day']] = [
                'Date' => $item['Day'],
                'Clicks' => $item['Clicks'],
            ];
        }
        # ./group by date & counting clicks
        
        return array_values($result);
    }

    /**
     * Получит стоимость рекламы по заданным кампания с группировкой по дате
     *
     * @param array $campaignIds
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getCost(array $campaignIds, $startDate = null, $endDate = null)
    {
        $selector = new Selector;

        $selector->setFields(['Date', 'Cost']);

        $selector->setPredicates([
            new Predicate('CampaignId', PredicateOperator::IN, $campaignIds),
        ]);

        $startDate = $startDate ? (new \DateTime($startDate))->format('Y-m-d') : (new \DateTime)->modify('-7 days')->format('Y-m-d') ;
        $endDate = $endDate ? (new \DateTime($endDate))->format('Y-m-d') : (new \DateTime)->format('Y-m-d');

        $selector->setDateRange(
            new DateRange($startDate, $endDate)
        );

        $reportDefinition = new ReportDefinition;
        $reportDefinition->setSelector($selector);
        $reportDefinition->setReportName(uniqid());
        $reportDefinition->setDateRangeType(ReportDefinitionDateRangeType::CUSTOM_DATE);
        $reportDefinition->setReportType(ReportDefinitionReportType::CAMPAIGN_PERFORMANCE_REPORT);
        $reportDefinition->setDownloadFormat(DownloadFormat::TSV);

        $reportDownloader = new ReportDownloader($this->adWordsSession);

        $reportSettingsOverride = (new ReportSettingsBuilder)
            ->skipReportHeader(true)
            ->skipReportSummary(true)
            ->build()
        ;

        $reportDownloadResult = $reportDownloader->downloadReport($reportDefinition, $reportSettingsOverride);

        $raw = $reportDownloadResult->getAsString();

        $data = TsvParser::rawToArray($raw);

        # /group by date & counting clicks
        $result = [];

        foreach ($data as $item) {
            if (isset($result[$item['Day']])) {
                $result[$item['Day']]['Cost'] += $item['Cost'];

                continue;
            }

            $result[$item['Day']] = [
                'Date' => $item['Day'],
                'Cost' => $item['Cost'],
            ];
        }
        # ./group by date & counting clicks

        return array_values($result);
    }

    public function getStatistics(array $campaigns, $startDate = null, $endDate = null)
    {
        $selector = new Selector;

        $selector->setFields(['Date', 'CampaignId', 'CampaignName', 'Clicks', 'Impressions', 'Cost', 'Conversions', 'CostPerConversion', 'ConversionRate']);

        $selector->setPredicates([
            new Predicate('CampaignId', PredicateOperator::IN, ArrayHelper::getColumn($campaigns, 'campaign_id')),
        ]);

        $startDate = $startDate ? (new \DateTime($startDate))->format('Y-m-d') : (new \DateTime)->modify('-7 days')->format('Y-m-d') ;
        $endDate = $endDate ? (new \DateTime($endDate))->format('Y-m-d') : (new \DateTime)->format('Y-m-d');

        $selector->setDateRange(
            new DateRange($startDate, $endDate)
        );

        $reportDefinition = new ReportDefinition;
        $reportDefinition->setSelector($selector);
        $reportDefinition->setReportName(uniqid());
        $reportDefinition->setDateRangeType(ReportDefinitionDateRangeType::CUSTOM_DATE);
        $reportDefinition->setReportType(ReportDefinitionReportType::CAMPAIGN_PERFORMANCE_REPORT);
        $reportDefinition->setDownloadFormat(DownloadFormat::TSV);

        $reportDownloader = new ReportDownloader($this->adWordsSession);

        $reportSettingsOverride = (new ReportSettingsBuilder)
            ->skipReportHeader(true)
            ->skipReportSummary(true)
            ->includeZeroImpressions(true)
            ->build()
        ;

        $reportDownloadResult = $reportDownloader->downloadReport($reportDefinition, $reportSettingsOverride);

        $raw = $reportDownloadResult->getAsString();

        $data = TsvParser::rawToArray($raw);

        return $data;
    }
}
