<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity\DoctrineYearlyPlanEntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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

    public function get(string $planId) : YearlyPlan
    {
        $yearlyPlan = $this->find($planId);
        if (is_null($yearlyPlan)){
            throw new NotFoundHttpException();
        }

        return $yearlyPlan;
    }

    public function find(string $planId) : ?YearlyPlan
    {
        /** @var null|YearlyPlan $yearlyPlan */
        $yearlyPlan = $this->repository->find($planId);
        return $yearlyPlan;
    }
}
