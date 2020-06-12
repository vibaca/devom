<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class GetYearlyPlanQueryDevotionalsQueryHandler implements QueryHandler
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
        try {
            return $this->repository->dailyDevotionals($query->planId());
        }catch (\Exception $exception){

            throw new BadRequestHttpException();
        }
    }
}
