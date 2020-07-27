<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class GetYearlyPlanQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetYearlyPlanQuery $query): YearlyPlanView
    {
        try {
            return $this->repository->get($query->planId());
        }catch (\Exception $exception){

            throw new BadRequestHttpException();
        }
    }
}
