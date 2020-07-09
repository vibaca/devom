<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class ShowYearlyPlanDevotionalQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function __invoke(ShowYearlyPlanDevotionalQuery $query): array
    {
        return $this->repository->dailyDevotional($query->planId(), $query->devotionalId());
    }
}
