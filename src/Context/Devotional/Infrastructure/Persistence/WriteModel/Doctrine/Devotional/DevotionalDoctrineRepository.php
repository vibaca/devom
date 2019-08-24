<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DevotionalDoctrineEntityRepository;

class DevotionalDoctrineRepository implements DevotionalRepository
{
    private $repository;

    public function __construct(DevotionalDoctrineEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function find(DevotionalId $devotionalId) : ?Devotional
    {
        // WIP: Implement find() method.
    }

    public function get(DevotionalId $devotionalId) : Devotional
    {
        // WIP: Implement get() method.
    }

    public function save(Devotional $devotional) : void
    {
        // WIP: Implement save() method.
    }
}
