<?php

namespace backend\services;

use Biplane\YandexDirect\Api\V5\Contract\GetCampaignsRequest;
use Biplane\YandexDirect\Api\V5\Contract\CampaignFieldEnum;
use Biplane\YandexDirect\Api\V5\Contract\CampaignGetItem;
use Biplane\YandexDirect\Api\V5\Report\ReportDefinitionBuilder;
use Biplane\YandexDirect\Api\V5\Report\FormatEnum;
use Biplane\YandexDirect\Api\V5\Report\ReportTypeEnum;
use Biplane\YandexDirect\Api\V5\Report\DateRangeTypeEnum;
use Biplane\YandexDirect\Api\V5\Report\FieldEnum;
use Biplane\YandexDirect\Api\V5\Report\FilterOperatorEnum;
use Biplane\YandexDirect\Api\V5\Report\ReportRequest;
use Biplane\YandexDirect\Api\V5\Reports;
use common\components\direct\UsersCollection;
use common\components\direct\ReportsCollection;
use common\helpers\TsvParser;
use yii\helpers\ArrayHelper;

class YandexDirectService
{
    /** @var UsersCollection */
    public $users;
    
    /** @var ReportsCollection */
    public $reports;
    
    /** @var Reports[] */
    private $_reports = [];
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param UsersCollection $users
     * @param ReportsCollection $reports
     */
    public function __construct(UsersCollection $users, ReportsCollection $reports)
    {
        $this->users = $users;
        $this->reports = $reports;
    }
    
    /**
     * Получит список всех рекламных кампаний
     * 
     * @return array
     */
    public function getCampaigns()
    {
        $request = GetCampaignsRequest::create()
            ->setFieldNames([
                CampaignFieldEnum::ID,
                CampaignFieldEnum::NAME,
            ])
        ;
        
        $campaigns = [];
        
        foreach ($this->users as $user) {
            $login = $user->getLogin();
            
            /** @var CampaignGetItem[] */
            $campaigns[/*!*/$login/*!*/] = $user->getCampaignsService()
                ->get($request)
                ->getCampaigns()
            ;
        }
        
        return $campaigns;
    }
    
    /**
     * Получит клики по заданным кампания с группировкой по дате
     * 
     * @param array $campaigns
     * 
     * @return array
     */
    public function getClicks(array $campaigns)
    {
        if (!$this->_reports) {
            foreach ($this->users as $user) {
                $this->_reports[$user->getLogin()] = new Reports($user);
            }
        }
        
        $startDate = (new \DateTime)->modify('-7 days')->format('Y-m-d');
        $endDate = (new \DateTime)->format('Y-m-d');
        
        $results = [];
        
        foreach ($campaigns as $userLogin => $campaignIds) {
            if (!$campaignIds) {
                continue;
            }
            
            $definition = (new ReportDefinitionBuilder)
                ->setFormat(FormatEnum::TSV)
                ->setReportName(uniqid())
                ->setReportType(ReportTypeEnum::CUSTOM_REPORT)
                ->setDateRangeType(DateRangeTypeEnum::CUSTOM_DATE, $startDate, $endDate)
                ->setFieldNames([FieldEnum::DATE, FieldEnum::CLICKS])
                ->addFilter(FieldEnum::CAMPAIGN_ID, FilterOperatorEnum::IN, $campaignIds)
            ;
            
            $request = (new ReportRequest)
                ->skipReportHeader()
                ->skipReportSummary()
            ;
            
            $request->setDefinition($definition);
            
            $response = $this->_reports[$userLogin]->getReady($request);
            
            $raw = $response->getData();
            
            $data = TsvParser::rawToArray($raw);
            
            # /combine
            if (!$results) {
                $results += $data;
                continue;
            }
            
            $columnKeysByDate = array_column($results, 'Date');
            
            foreach ($data as $item) {
                $key = array_search($item['Date'], $columnKeysByDate);
                
                if (false === $key) {
                    $results[] = $item;
                    continue;
                }
                
                $results[$key]['Clicks'] += $item['Clicks'];
            }
            # ./combine
        }
        
        return $results;
    }

    /**
     * Получит клики по заданным кампания с группировкой по дате
     *
     * @param array $campaigns
     * @param string $startDate
     * @param string $endDate
     *
     * @return array
     */
    public function getCost(array $campaigns, $startDate = null, $endDate = null)
    {
        if (!$this->_reports) {
            foreach ($this->users as $user) {
                $this->_reports[$user->getLogin()] = new Reports($user);
            }
        }

        $startDate = $startDate ? (new \DateTime($startDate))->format('Y-m-d') : (new \DateTime)->modify('-7 days')->format('Y-m-d') ;
        $endDate = $endDate ? (new \DateTime($endDate))->format('Y-m-d') : (new \DateTime)->format('Y-m-d');

        $results = [];

        foreach ($campaigns as $userLogin => $campaignIds) {
            if (!$campaignIds) {
                continue;
            }

            $definition = (new ReportDefinitionBuilder)
                ->setFormat(FormatEnum::TSV)
                ->setReportName(uniqid())
                ->setReportType(ReportTypeEnum::CUSTOM_REPORT)
                ->setDateRangeType(DateRangeTypeEnum::CUSTOM_DATE, $startDate, $endDate)
                ->setFieldNames([FieldEnum::DATE, FieldEnum::COST])
                ->addFilter(FieldEnum::CAMPAIGN_ID, FilterOperatorEnum::IN, $campaignIds)
            ;

            $request = (new ReportRequest)
                ->skipReportHeader()
                ->skipReportSummary()
            ;

            $request->setDefinition($definition);

            $response = $this->_reports[$userLogin]->getReady($request);

            $raw = $response->getData();

            $data = TsvParser::rawToArray($raw);

            # /combine
            if (!$results) {
                $results += $data;
                continue;
            }

            $columnKeysByDate = array_column($results, 'Date');

            foreach ($data as $item) {
                $key = array_search($item['Date'], $columnKeysByDate);

                if (false === $key) {
                    $results[] = $item;
                    continue;
                }

                $results[$key]['Cost'] += $item['Cost'];
            }
            # ./combine
        }

        return $results;
    }

    public function getStatistics(array $campaigns, $startDate = null, $endDate = null)
    {
        if (!$this->_reports) {
            foreach ($this->users as $user) {
                $this->_reports[$user->getLogin()] = new Reports($user);
            }
        }

        $startDate = $startDate ? (new \DateTime($startDate))->format('Y-m-d') : (new \DateTime)->modify('-7 days')->format('Y-m-d') ;
        $endDate = $endDate ? (new \DateTime($endDate))->format('Y-m-d') : (new \DateTime)->format('Y-m-d');

        $results = [];

        foreach ($campaigns as $userLogin => $campaignIds) {
            if (!$campaignIds) {
                continue;
            }

            $definition = (new ReportDefinitionBuilder)
                ->setFormat(FormatEnum::TSV)
                ->setReportName(uniqid())
                ->setReportType(ReportTypeEnum::CUSTOM_REPORT)
                ->setDateRangeType(DateRangeTypeEnum::CUSTOM_DATE, $startDate, $endDate)
                ->setFieldNames([FieldEnum::DATE, FieldEnum::CLICKS, FieldEnum::COST, FieldEnum::CONVERSIONS, FieldEnum::CAMPAIGN_ID, FieldEnum::CAMPAIGN_NAME])
                ->addFilter(FieldEnum::CAMPAIGN_ID, FilterOperatorEnum::IN, $campaignIds)
            ;

            $request = (new ReportRequest)
                ->skipReportHeader()
                ->skipReportSummary()
            ;

            $request->setDefinition($definition);

            $response = $this->_reports[$userLogin]->getReady($request);

            $raw = $response->getData();

            $data = TsvParser::rawToArray($raw);

            empty($data) ?: $results = array_merge($data, $results); ;
        }

        return $results;
    }
}
