<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity\DoctrineYearlyPlanEntityRepository;

class DoctrineYearlyPlanRepository implements YearlyPlanRepository
{
    private $repository;

    public function __construct(DoctrineYearlyPlanEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function save(YearlyPlan $yearlyPlan) : void
    {
        $this->repository->save($yearlyPlan);
    }
}
