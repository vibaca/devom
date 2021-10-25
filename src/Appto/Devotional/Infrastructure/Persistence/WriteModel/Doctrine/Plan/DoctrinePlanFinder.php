<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan;

use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\Domain\Plan\PlanFinder;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity\PlanEntityFinder;

class DoctrinePlanFinder implements PlanFinder
{
    private $repository;

    public function __construct(PlanEntityFinder $planEntityFinder)
    {
        $this->repository = $planEntityFinder;
    }
    /**
     * @return YearlyPlan[]
     */
    public function find(SearchCriteria $criteria): array
    {
        return $this->repository->findAllByCriteria($criteria);
    }
}
