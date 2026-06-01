<?php

namespace common\components\datemap;

use DateInterval;
use DatePeriod;
use Carbon\Carbon;

class DateMap
{
    protected $dateRegex = '~(\d{4}-\d{2}-\d{2})~';
    
    public function create($startDate, $endDate, $groupBy, \Closure $callback)
    {
        if (!preg_match($this->dateRegex, $startDate) || !preg_match($this->dateRegex, $endDate)) {
            throw new DateRegexException;
        }
        
        $startDate = new Carbon($startDate);
        $endDate = new Carbon($endDate);
        
        if ($startDate > $endDate) {
            throw new BackwardsPeriodException;
        }
        
        if (!preg_match('~(day|week|month)~', $groupBy)) {
            throw new InvalidGroupException;
        }
        
        $intervalSpec = str_replace(
            ['day', 'week', 'month'],
            ['P1D', 'P7D', 'P1M'],
            $groupBy
        );
        
        // rewind end date to 23:59:59
        $endDate->endOfDay();
        
        // clone start & end date for period range
        $startDatePeriod = clone $startDate;
        $endDatePeriod = clone $endDate;
        
        // expand period range of start & end date to min & max date for week or month
        if ($intervalSpec === 'P7D') {
            $startDatePeriod->startOfWeek();
            $endDatePeriod->endOfWeek();
        } elseif ($intervalSpec === 'P1M') {
            $startDatePeriod->startOfMonth();
            $endDatePeriod->endOfMonth();
        }
        
        $dateInterval = new DateInterval($intervalSpec);
        $datePeriod = new DatePeriod($startDatePeriod, $dateInterval, $endDatePeriod);
        
        $periodName = ucfirst($groupBy);
        
        $dateMap = [];
        
        foreach ($datePeriod as $date) {
            $fromDate = clone call_user_func([$date, 'startOf' . $periodName]);
            $toDate = call_user_func([$date, 'endOf' . $periodName]);
            
            $from = ($startDate > $fromDate) ? $startDate : $fromDate;
            $to = ($endDate < $toDate) ? $endDate : $toDate;
            
            $result = $callback($from, $to);
            
            if (!is_array($result)) {
                throw new CallbackArrayException;
            }
            
            $dateMap[] = $result;
        }
        
        return array_reverse($dateMap);
    }
}
