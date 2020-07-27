<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity\DoctrineYearlyPlanViewRepository;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\Filter;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\DailyDevotionalViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineYearlyPlanRepository implements YearlyPlanViewRepository
{
    private $repository;
    private $yearlyPlanViewAssembler;
    private $dailyDevotionalViewAssembler;

    public function __construct(
        DoctrineYearlyPlanViewRepository $doctrineRepository,
        YearlyPlanViewAssembler $yearlyPlanViewAssembler,
        DailyDevotionalViewAssembler $dailyDevotionalViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->yearlyPlanViewAssembler = $yearlyPlanViewAssembler;
        $this->dailyDevotionalViewAssembler = $dailyDevotionalViewAssembler;
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId) : array
    {
         $dailyDevotionals = $this->repository->getDailyDevotionals($planId);
         return array_map(function ($dailyDevotional){
             return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);
         }, $dailyDevotionals);
    }

    public function dailyDevotional(string $planId, string $devotionalId) : DailyDevotionalView
    {
        $dailyDevotional = $this->repository->getDailyDevotional($planId, $devotionalId);

        return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);

    }

    /**
     * @param Filter $filter
     * @return array
     */
    public function findByFilter(Filter $filter): array
    {
        $plans = $this->repository->findByDevotionalId($filter->value());
        return array_map(function ($yearlyPlan){
            return $this->yearlyPlanViewAssembler->assemble($yearlyPlan);
        }, $plans);
    }

    public function get(string $planId) : YearlyPlanView
    {
        $plan = $this->repository->find($planId);
        if (is_null($plan)){
            throw new NotFoundHttpException();
        }

        return $this->yearlyPlanViewAssembler->assemble($plan);
    }
}