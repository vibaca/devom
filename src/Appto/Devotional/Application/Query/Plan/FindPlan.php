<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\Domain\Plan\PlanFinder;
use Appto\Devotional\Domain\Plan\YearlyPlan;

class FindPlan implements QueryHandler
{
    private $finder;

    public function __construct(PlanFinder $finder)
    {
        $this->finder = $finder;
    }

    /**
     * @return YearlyPlan[]
     */
    public function __invoke(FindPlanRequest $query): array
    {
        return $this->finder->find($this->buildSearchCriteria($query));
    }

    private function buildSearchCriteria(FindPlanRequest $query): SearchCriteria
    {
        $criteria = new SearchCriteria();
        foreach ($query->filters() as $key => $value) {
            $criteria->add(new Filter($key, '=', $value));
        }
        return $criteria;
    }
}
