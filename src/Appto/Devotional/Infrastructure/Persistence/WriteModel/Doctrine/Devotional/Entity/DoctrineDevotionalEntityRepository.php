<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity;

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

    public function save(Devotional $devotional): void
    {
        $this->registry->getManager()->persist($devotional);
        $this->registry->getManager()->flush($devotional);
    }

    public function remove(Devotional $devotional): void
    {
        $this->registry->getManager()->remove($devotional);
        $this->registry->getManager()->flush($devotional);
    }
}
