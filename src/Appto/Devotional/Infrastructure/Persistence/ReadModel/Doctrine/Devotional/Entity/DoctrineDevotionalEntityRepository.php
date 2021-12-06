<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional\Entity;

use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Common\Domain\Pagination\Pagination;
use Appto\Devotional\Domain\Devotional\Devotional;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

class DoctrineDevotionalEntityRepository extends ServiceEntityRepository
{
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, Devotional::class);
    }

    public function total(SearchCriteria $criteria): int
    {
        $qb = $this->createQueryBuilder('d')
            ->select("count(d.id.value) as total");
        $qb = $this->filterQB($criteria, $qb);

        $query = $qb->getQuery();
        return (int)$query->getSingleScalarResult();
    }

    /**
     * @return Devotional[]
     */
    public function findByCriteria(SearchCriteria $criteria, Pagination $pagination): array
    {
        $qb = $this->createQueryBuilder('d')
            ->orderBy('d.createdAt.dateTime', 'DESC');

        $qb = $this->filterQB($criteria, $qb);

        $qb->setFirstResult($pagination->offset())
            ->setMaxResults($pagination->limit())
            ;

        $query = $qb->getQuery();
        return $query->execute();
    }

    private function filterQB(SearchCriteria $criteria, QueryBuilder $qb = null): QueryBuilder
    {
        $qb = $qb ?? $this->createQueryBuilder('d');

        /** @var Filter $filter */
        foreach ($criteria->filters() as $filter) {
            switch ($filter->name()) {
                case 'authorId':
                    $qb->andWhere('d.authorId.value = :authorId')
                        ->setParameter('authorId', $filter->value());
                    break;
                case 'status':
                    $qb->andWhere('d.status.value = :status')
                    ->setParameter('status', $filter->value());
                    break;
                case 'title':
                    $title = strtoupper($filter->value());
                    $qb->andWhere("upper(d.title.value) LIKE '%$title%'");
                    break;
                case 'topicId':
                    $topicId = $filter->value();
                    $qb->andWhere("JSON_TEXT(d.topics) LIKE '%$topicId%'")
//                    $qb->andWhere("CAST(d.topics AS TEXT) LIKE '%$topicId%'")
//                    $qb->andWhere("(d.topics::JSONB ? '$topicId') = true")
                    ;
                    break;
            }
        }

        return $qb;
    }

    /**
     * @return Devotional[]
     */
    public function findAllByCriteria(SearchCriteria $criteria): array
    {
        $qb = $this->filterQB($criteria);
        $query = $qb->getQuery();
        return $query->execute();
    }
}
