<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class GetYearlyPlanDevotionalQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetYearlyPlanDevotionalQuery $query): DailyDevotionalView
    {
        return $this->repository->dailyDevotional($query->planId(), $query->devotionalId());
    }
}
