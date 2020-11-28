<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\Domain\Plan\PlanNotFoundException;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class GetYearlyPlanDevotionalsQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function __invoke(GetYearlyPlanDevotionalsQuery $query): array
    {
        $yearlyPlan = $this->repository->find($query->planId());
        if(!$yearlyPlan){
            throw new PlanNotFoundException($query->planId());
        }

        return $this->repository->dailyDevotionals($query->planId());
    }
}
