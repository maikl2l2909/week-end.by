<?php

namespace backend\models;

use common\helpers\YaMetrikaInherited;

class YandexMetrikaService
{
    public $client;
    
    //public function __construct(\AXP\YaMetrika\YaMetrika $client)
    public function __construct(YaMetrikaInherited $client)
    {
        $this->client = $client;
    }
    
    public function getDailyReport($citySlug, $goalId, $startDate = null, $endDate = null)
    {
        $params = [
            'date1' => $startDate ?: '14daysAgo',
            'date2' => $endDate ?: 'today',
            'dimensions' => 'ym:s:date',
            'metrics' => 'ym:s:goal<goal_id>conversionRate',
//            'metrics' => 'ym:s:goal<goal_id>conversionRate,ym:s:goal<goal_id>visits,ym:s:visits',
            'filters' => "ym:pv:URL=*'*{$citySlug}/kvartiry-na*'",
            'sort' => '-ym:s:date',
            'goal_id' => $goalId,
            'limit' => 1095, // 3 years
        ];
        
        $result = $this->client->customQuery($params)->data;
        
        return $this->asDataTable($result);
    }
    
    private function asDataTable(array $result)
    {
        $query = $result['query'];
        $data = $result['data'];
        
        $dataTable = [];
        
        foreach ($data as $i => $item) {
            foreach ($item['dimensions'] as $j => $dimension) {
                $dimensionName = preg_replace('/ym:s:/', null, $query['dimensions'][$j]);
                $dataTable[$i][$dimensionName] = $dimension['name'];
            }

            foreach ($item['metrics'] as $key => $value) {
                $metricName = preg_replace('/ym:s:/', null, $query['metrics'][$key]);
                $metricName = preg_replace('/^(goal)(\d+)(conversionRate)$/', "conversion_rate", $metricName);
                $dataTable[$i][$metricName] = $value;
            }
        }

        return $dataTable;
    }

    public function getDailyVisitsReport($citySlug, $goalId, $startDate = null, $endDate = null, $urlCategoryName)
    {
        $params = [
            'date1' => $startDate ?: '14daysAgo',
            'date2' => $endDate ?: 'today',
            'dimensions' => 'ym:s:date',
            'metrics' => 'ym:s:goal<goal_id>visits,ym:s:visits',
            'filters' => "ym:pv:URL=*'*{$citySlug}/{$urlCategoryName}*'",
            'sort' => '-ym:s:date',
            'goal_id' => $goalId,
            'limit' => 1095, // 3 years
        ];

        $result = $this->client->customQuery($params)->data;

        return $this->asDataGoalVisitsTable($result);
    }

    private function asDataGoalVisitsTable(array $result)
    {
        $query = $result['query'];
        $data = $result['data'];

        $dataTable = [];

        foreach ($data as $i => $item) {
            foreach ($item['dimensions'] as $j => $dimension) {
                $dimensionName = preg_replace('/ym:s:/', null, $query['dimensions'][$j]);
                $dataTable[$i][$dimensionName] = $dimension['name'];
            }

            foreach ($item['metrics'] as $key => $value) {
                $metricName = preg_replace('/ym:s:/', null, $query['metrics'][$key]);
                $metricName = preg_replace('/^(goal)(\d+)(visits)$/', "goal_visits", $metricName);
                $dataTable[$i][$metricName] = $value;
            }
        }

        return $dataTable;
    }
}
