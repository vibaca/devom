<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
            throw new NotFoundHttpException("Resource not found with id <{$query->planId()}>");
        }

        $dailyDevotional = $this->repository->dailyDevotional($query->planId(), $query->devotionalId());
        if(!$dailyDevotional){
            throw new NotFoundHttpException("Resource not found with id <{$query->devotionalId()}>");
        }

        return $dailyDevotional;
    }
}
