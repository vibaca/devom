<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;
use Doctrine\DBAL\FetchMode;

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

        $sql = "SELECT d.id, d.title, d.passage_text as passageText, 
                d.passage_reference as passageReference, d.content, d.bible_reading as bibleReading, 
                d.audio_url_value as audioUrl, d.author_id as authorId, d.publisher_id as publisherId, 
                d.topics, d.status, dd.day 
                FROM dev_yearly_plan y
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

        return $stmt->fetchAll(FetchMode::STANDARD_OBJECT);
    }

    public function findDailyDevotionalsByPlanIdAndDevotionalId(string $planId, string $devotionalId): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT d.id, d.title, d.passage_text as passageText, 
                d.passage_reference as passageReference, d.content, d.bible_reading as bibleReading, 
                d.audio_url_value as audioUrl, d.author_id as authorId, d.publisher_id as publisherId, 
                d.topics, d.status, dd.day 
                FROM dev_yearly_plan y
                JOIN dev_yearly_plan_daily_devotionals yd
                ON y.id = yd.plan_id
                JOIN dev_daily_devotional dd
                ON dd.entity_id = yd.daily_devotional_id
                JOIN dev_devotional d
                ON d.id = dd.devotional_id
                WHERE y.id = ? AND dd.devotional_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $planId);
        $stmt->bindValue(2, $devotionalId);
        $stmt->execute();

        return $stmt->fetchAll(FetchMode::STANDARD_OBJECT);
    }

    public function findByDevotionalId(string $devotionalId): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT y.id, y.year_value as year
                FROM dev_yearly_plan y
                JOIN dev_yearly_plan_daily_devotionals yd
                ON y.id = yd.plan_id
                JOIN dev_daily_devotional dd
                ON dd.entity_id = yd.daily_devotional_id
                WHERE dd.devotional_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $devotionalId);
        $stmt->execute();

        return $stmt->fetchAll(FetchMode::STANDARD_OBJECT);
    }
}
