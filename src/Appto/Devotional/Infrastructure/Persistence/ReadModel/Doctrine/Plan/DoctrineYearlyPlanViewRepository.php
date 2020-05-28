<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity\DoctrineYearlyPlanEntityRepository;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class DoctrineYearlyPlanViewRepository implements YearlyPlanViewRepository
{
    private $repository;
    private $yearlyPlanViewAssembler;

    public function __construct(
        DoctrineYearlyPlanEntityRepository $doctrineRepository,
        YearlyPlanViewAssembler $yearlyPlanViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->yearlyPlanViewAssembler = $yearlyPlanViewAssembler;
    }

    public function get(string $planId) : YearlyPlanView
    {
        return $this->yearlyPlanViewAssembler->assemble($this->repository->find($planId));
    }


    public function all() : array
    {
        //WIP custom query with all required view fields
        $yearlyPlans = $this->repository->findAll();

        return array_map(
            function (YearlyPlan $yearlyPlan) {
                return $this->yearlyPlanViewAssembler->assemble($yearlyPlan);
            },
            $yearlyPlans
        );
    }
}