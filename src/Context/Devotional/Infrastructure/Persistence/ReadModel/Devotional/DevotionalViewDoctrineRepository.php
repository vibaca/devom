<?php

namespace Appto\Devotional\Infrastructure\Persistence\Doctrine\ReadModel\Devotional;

use Appto\Devotional\Infrastructure\Persistence\Doctrine\WriteModel\Devotional\Entity\DevotionalDoctrineEntityRepository;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Devotional\View\Devotional\PaginatedDevotionalView;
use Appto\Shared\View\PageLimit;

class DevotionalViewDoctrineRepository implements DevotionalViewRepository
{
    private $repository;

    public function __construct(DevotionalDoctrineEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }
    public function get(string $devotionalId) : DevotionalView
    {
        // WIP: Implement get() method.
    }

    public function all(PageLimit $pageLimit) : PaginatedDevotionalView
    {
        // WIP: Implement all() method.
    }
}
