<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\PlanIdFilter;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetYearlyPlanQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetYearlyPlanQuery $query): YearlyPlanView
    {
        $yearlyPlan = $this->repository->find($query->planId());
        if(!$yearlyPlan){
            throw new NotFoundHttpException("Resource not found with id <{$query->planId()}>");
        }
        return $yearlyPlan;
    }
}
