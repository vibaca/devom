<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity\DoctrineYearlyPlanViewRepository;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class DoctrineYearlyPlanRepository implements YearlyPlanViewRepository
{
    private $repository;
    private $yearlyPlanViewAssembler;

    public function __construct(
        DoctrineYearlyPlanViewRepository $doctrineRepository,
        YearlyPlanViewAssembler $yearlyPlanViewAssembler
//        DailyDevotionalViewAssembler $dailyDevotionalViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->yearlyPlanViewAssembler = $yearlyPlanViewAssembler;
//        $this->dailyDevotionalViewAssembler = $dailyDevotionalViewAssembler;
    }

    public function get(string $planId) : YearlyPlanView
    {
        return $this->yearlyPlanViewAssembler->assemble($this->repository->find($planId));
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId) : array
    {
         $dailyDevotionals = $this->repository->findDailyDevotionalsByPlanId($planId);
         var_dump($dailyDevotionals);
         return array_map(function ($dailyDevotional){
//             return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);
         }, $dailyDevotionals);
    }
}