<?php

namespace Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category\Entity;

use Appto\Taxonomy\Domain\Category\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Persistence\ManagerRegistry;

class DoctrineCategoryEntityRepository extends ServiceEntityRepository
{
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
        parent::__construct($registry, Category::class);
    }

    public function save(Category $devotional): void
    {
        $this->registry->getManager()->persist($devotional);
    }
}
