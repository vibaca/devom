<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional\Entity;

use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\Domain\Devotional\Devotional;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

class DoctrineDevotionalEntityRepository extends ServiceEntityRepository
{
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, Devotional::class);
    }

    /**
     * @return Devotional[]
     */
    public function findAllByCriteria(SearchCriteria $criteria): array
    {
        $qb = $this->createQueryBuilder('d');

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
                    $qb->andWhere('d.title.value = :title')
                    ->setParameter('title', $filter->value());
                    break;
                case 'topicId':
                    //WIP
                    $qb->andWhere('d.topics LIKE :topicId%')
                        ->setParameter('topicId', $filter->value());
                    break;
            }
        }

        $query = $qb->getQuery();
        return $query->execute();
    }
}
