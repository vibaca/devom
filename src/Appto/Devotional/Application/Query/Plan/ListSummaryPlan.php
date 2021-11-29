<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\View\Plan\SummaryPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class ListSummaryPlan implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return SummaryPlanView[]
     */
    public function __invoke(ListYearlyPlanRequest $query): array
    {
        return $this->repository->allSummary($this->buildSearchCriteria($query));
    }

    private function buildSearchCriteria(ListYearlyPlanRequest $query): SearchCriteria
    {
        $criteria = new SearchCriteria();
        foreach ($query->filters() as $key => $value) {
            $criteria->add(new Filter($key, '=', $value));
        }
        return $criteria;
    }
}
