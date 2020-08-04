<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
            throw new NotFoundHttpException("Resource not found with id <{$query->planId()}>");
        }

        return $this->repository->dailyDevotionals($query->planId());
    }
}
