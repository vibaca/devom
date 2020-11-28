<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\Domain\Plan\DailyDevotionalNotFoundException;
use Appto\Devotional\Domain\Plan\PlanNotFoundException;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class GetYearlyPlanDevotionalQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetYearlyPlanDevotionalQuery $query): ?DailyDevotionalView
    {
        $yearlyPlan = $this->repository->find($query->planId());
        if(!$yearlyPlan){
            throw new PlanNotFoundException($query->planId());
        }

        $dailyDevotional = $this->repository->dailyDevotional($query->planId(), $query->devotionalId());
        if(!$dailyDevotional){
            throw new DailyDevotionalNotFoundException($query->devotionalId());
        }

        return $dailyDevotional;
    }
}
