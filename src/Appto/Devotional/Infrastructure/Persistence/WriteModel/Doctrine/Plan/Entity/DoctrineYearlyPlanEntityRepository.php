<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineYearlyPlanEntityRepository extends ServiceEntityRepository
{
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, YearlyPlan::class);
    }

    public function save(YearlyPlan $yearlyPlan): void
    {
        $this->registry->getManager()->persist($yearlyPlan);
    }
}
