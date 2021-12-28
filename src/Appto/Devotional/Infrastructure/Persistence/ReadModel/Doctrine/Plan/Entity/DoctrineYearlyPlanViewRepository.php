<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity;

use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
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

    /**
     * @return \stdClass[]
     */
    public function getDailyDevotionals(string $planId): array
    {
        $conn = $this->registry->getConnection();

        $sql = "SELECT d.id, d.title,
                d.passage_text as \"passageText\", 
                d.passage_reference as \"passageReference\",
                d.content, d.bible_reading as \"bibleReading\", 
                d.audio_url_value as \"audioUrl\",
                d.author_id as \"authorId\",
                d.publisher_id as \"publisherId\", 
                d.topics,
                d.status, 
                d.created_at_date_time as \"createdAt\",
                d.created_at_date_time as \"updatedAt\",
                dd.day
                FROM dev_yearly_plan y
                JOIN dev_yearly_plan_daily_devotionals yd ON y.id = yd.plan_id
                JOIN dev_daily_devotional dd ON dd.entity_id = yd.daily_devotional_id
                LEFT JOIN dev_devotional d ON d.id = dd.devotional_id
                WHERE y.id = ?
                ORDER BY dd.day desc";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $planId);
        $stmt->execute();

        return $stmt->fetchAll(FetchMode::STANDARD_OBJECT);
    }

    public function findDailyDevotional(string $planId, string $devotionalId): ?\stdClass
    {
        $conn = $this->registry->getConnection();

        $sql = "SELECT d.id, d.title,
                d.passage_text as \"passageText\", 
                d.passage_reference as \"passageReference\",
                d.content, d.bible_reading as \"bibleReading\", 
                d.audio_url_value as \"audioUrl\",
                d.author_id as \"authorId\",
                d.publisher_id as \"publisherId\", 
                d.topics,
                d.status, 
                d.created_at_date_time as \"createdAt\",
                d.created_at_date_time as \"updatedAt\",
                dd.day
                FROM dev_yearly_plan y
                JOIN dev_yearly_plan_daily_devotionals yd
                ON y.id = yd.plan_id
                JOIN dev_daily_devotional dd
                ON dd.entity_id = yd.daily_devotional_id
                LEFT JOIN dev_devotional d
                ON d.id = dd.devotional_id
                WHERE y.id = ? AND dd.devotional_id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $planId);
        $stmt->bindValue(2, $devotionalId);
        $stmt->execute();

        $result = $stmt->fetch(FetchMode::STANDARD_OBJECT);

        return $result ? $result : null;
    }

    /**
     * @return YearlyPlan[]
     */
    public function findAllByCriteria(SearchCriteria $criteria): array
    {
        $qb = $this->createQueryBuilder('p')
                ->addSelect('count(dd.day.value) as numDailyDevotionals')
                ->leftJoin('p.dailyDevotionals', 'dd')
                ->groupBy('p.id.value')
        ;

        /** @var Filter $filter */
        foreach ($criteria->filters() as $filter) {
            switch ($filter->name()) {
                case 'status':
                    $qb->andWhere('p.status.value = :status')
                    ->setParameter('status', $filter->value());
                    break;
                case 'devotionalId':
                    $qb->andWhere('dd.devotionalId.value = :devotionalId')
                    ->setParameter('devotionalId', $filter->value());
                    break;
                case 'authorId':
                    $qb->andWhere('p.authorId.value = :authorId')
                    ->setParameter('authorId', $filter->value());
                    break;
                case 'topicId':
                    $qb->andWhere('p.topicId.value = :topicId')
                    ->setParameter('topicId', $filter->value());
                    break;
            }
        }

        $query = $qb->getQuery();
        return $query->execute();
    }
}
