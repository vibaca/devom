<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\Criteria\SearchCriteria;

interface PlanFinder
{
    /**
     * @return YearlyPlan[]
     */
    public function find(SearchCriteria $criteria): array;
}
