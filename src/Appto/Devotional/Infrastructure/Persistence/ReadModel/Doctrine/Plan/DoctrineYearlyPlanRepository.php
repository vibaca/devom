<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity\DoctrineYearlyPlanViewRepository;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\Filter;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\DailyDevotionalViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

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
         $dailyDevotionals = $this->repository->findDailyDevotionalsByPlanId($planId);
         return array_map(function ($dailyDevotional){
             return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);
         }, $dailyDevotionals);
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotional(string $planId, string $devotionalId) : array
    {
        $dailyDevotionals = $this->repository->findDailyDevotionalsByPlanIdAndDevotionalId($planId, $devotionalId);
        return array_map(function ($dailyDevotional){
            return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);
        }, $dailyDevotionals);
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
}