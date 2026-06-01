<?php

namespace common\components\direct;

use Ramsey\Collection\AbstractCollection;
use Biplane\YandexDirect\Api\V5\Reports;

class ReportsCollection extends AbstractCollection
{
    public function getType()
    {
        return Reports::class;
    }
}
