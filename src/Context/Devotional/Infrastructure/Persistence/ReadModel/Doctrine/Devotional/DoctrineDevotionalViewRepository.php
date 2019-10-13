<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DoctrineDevotionalEntityRepository;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Devotional\View\Devotional\PaginatedDevotionalView;
use Appto\Shared\View\PageLimit;

class DoctrineDevotionalViewRepository implements DevotionalViewRepository
{
    private $repository;

    public function __construct(DoctrineDevotionalEntityRepository $doctrineRepository)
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
