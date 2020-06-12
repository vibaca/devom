<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

class DoctrineYearlyPlanViewRepository extends ServiceEntityRepository
{
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, YearlyPlan::class);
    }

    public function findDailyDevotionalsByPlanId(string $planId): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT * FROM dev_yearly_plan y
        JOIN dev_yearly_plan_daily_devotionals yd
        ON y.id = yd.plan_id
        JOIN dev_daily_devotional dd
        ON dd.entity_id = yd.daily_devotional_id
        JOIN dev_devotional d
        ON d.id = dd.devotional_id
        WHERE y.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $planId);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
