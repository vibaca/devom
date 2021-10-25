<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity;

use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

class PlanEntityFinder extends ServiceEntityRepository
{
    private ManagerRegistry $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, YearlyPlan::class);
    }
    /**
     * @return YearlyPlan[]
     */
    public function findAllByCriteria(SearchCriteria $criteria): array
    {
        $qb = $this->createQueryBuilder('p');

        /** @var Filter $filter */
        foreach ($criteria->filters() as $filter) {
            switch ($filter->name()) {
                case 'status':
                    $qb->andWhere('p.status.value = :status')
                        ->setParameter('status', $filter->value());
                    break;
                case 'devotionalId':
                    $qb->leftJoin('p.dailyDevotionals', 'dd')
                        ->andWhere('dd.devotionalId.value = :devotionalId')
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
