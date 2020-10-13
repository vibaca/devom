<?php
declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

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

    public function remove(YearlyPlan $yearlyPlan): void
    {
        $this->registry->getManager()->remove($yearlyPlan);
    }
}
